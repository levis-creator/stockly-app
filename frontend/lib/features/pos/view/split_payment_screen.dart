import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';

import '../cart/cart_cubit.dart';
import '../../../common/utils/currency.dart';
import '../../../common/payments/payment_processor.dart';
import 'payment_overlay.dart';
import '../../../common/utils/responsive.dart';

class SplitPaymentScreen extends StatefulWidget {
  const SplitPaymentScreen({super.key});

  @override
  State<SplitPaymentScreen> createState() => _SplitPaymentScreenState();
}

class _SplitPaymentScreenState extends State<SplitPaymentScreen> {
  int count = 2;
  late List<TextEditingController> ctrls;
  bool processing = false;

  @override
  void initState() {
    super.initState();
    ctrls = List.generate(count, (_) => TextEditingController());
  }

  @override
  Widget build(BuildContext context) {
    final total = context.select((CartCubit c) => c.state.total);
    final equal = (total / count);
    for (int i = 0; i < ctrls.length; i++) {
      ctrls[i].text = equal.toStringAsFixed(2);
    }
    return Scaffold(
      appBar: AppBar(leading: BackButton(onPressed: () => context.pop()), title: const Text('Split Payment')),
      body: LayoutBuilder(builder: (context, constraints) {
        final double w = constraints.maxWidth;
        final bool stacked = isPhoneWidth(w);
        final Widget left = Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          Text('Choose how many payments you want to split the bill into.'),
          const SizedBox(height: 12),
          Row(children: [
            IconButton(onPressed: count > 2 ? () => setState(() { count--; ctrls.removeLast(); }) : null, icon: const Icon(Icons.remove_circle_outline)),
            Text('$count', style: Theme.of(context).textTheme.titleLarge),
            IconButton(onPressed: () => setState(() { count++; ctrls.add(TextEditingController()); }), icon: const Icon(Icons.add_circle_outline)),
          ]),
          const SizedBox(height: 16),
          Expanded(
            child: ListView.separated(
              itemCount: count,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (context, i) => _SplitRow(index: i + 1, controller: ctrls[i]),
            ),
          ),
        ]);
        final Widget right = const _SidebarTotal();
        return Stack(children: [
          Padding(
            padding: const EdgeInsets.all(24),
            child: stacked ? Column(children: [Expanded(child: left), SizedBox(height: 340, child: right)]) : Row(children: [Expanded(child: left), right]),
          ),
          PaymentOverlay(visible: processing),
        ]);
      }),
      bottomNavigationBar: Padding(
        padding: const EdgeInsets.all(16),
        child: FilledButton(
          onPressed: () async {
            final double sum = ctrls.fold(0.0, (s, c) => s + (double.tryParse(c.text) ?? 0));
            if ((sum - total).abs() > 0.01) {
              ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Split must equal ${formatAmount(total)}')));
              return;
            }
            setState(() => processing = true);
            for (final TextEditingController c in ctrls) {
              final double amt = double.tryParse(c.text) ?? 0;
              final PaymentResult res = await paymentProcessor.charge(method: PaymentMethod.cash, amount: amt);
              if (!res.success) {
                if (!mounted) return;
                setState(() => processing = false);
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Part failed: ${res.message ?? 'Declined'}')));
                return;
              }
            }
            if (!mounted) return;
            setState(() => processing = false);
            context.pop();
          },
          child: const Text('Charge'),
        ),
      ),
    );
  }
}

class _SplitRow extends StatelessWidget {
  const _SplitRow({required this.index, required this.controller});
  final int index;
  final TextEditingController controller;
  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(children: [
        Expanded(child: ListTile(title: const Text('Select Payment'), subtitle: const Text('Cash'), leading: const Icon(Icons.money))),
        const SizedBox(width: 12),
        SizedBox(width: 160, child: TextField(controller: controller, decoration: const InputDecoration(prefixText: '£'))),
        const SizedBox(width: 12),
        SizedBox(width: 120, child: FilledButton(onPressed: () {}, child: const Text('Charge'))),
      ]),
    );
  }
}

class _SidebarTotal extends StatelessWidget {
  const _SidebarTotal();
  @override
  Widget build(BuildContext context) {
    final state = context.watch<CartCubit>().state;
    return ConstrainedBox(
      constraints: const BoxConstraints.tightFor(width: 360),
      child: Padding(
        padding: const EdgeInsets.only(left: 24),
        child: Card(
          clipBehavior: Clip.antiAlias,
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
              Text('Current Order', style: Theme.of(context).textTheme.titleLarge),
              const SizedBox(height: 12),
              Expanded(
                child: ListView(children: [
                  ...state.items.map((e) => ListTile(title: Text(e.name), trailing: Text('${e.qty}  ${formatAmount(e.price)}'))),
                ]),
              ),
              const Divider(),
              _kv('Subtotal', formatAmount(state.subtotal)),
              _kv('Discount', formatAmount(state.discount)),
              _kv('Tax', formatAmount(state.tax)),
              const SizedBox(height: 8),
              _kv('Total', formatAmount(state.total), isBold: true),
            ]),
          ),
        ),
      ),
    );
  }

  Widget _kv(String k, String v, {bool isBold = false}) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 2),
        child: Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
          Text(k, style: TextStyle(fontWeight: isBold ? FontWeight.w600 : null)),
          Text(v, style: TextStyle(fontWeight: isBold ? FontWeight.w700 : null)),
        ]),
      );
}


