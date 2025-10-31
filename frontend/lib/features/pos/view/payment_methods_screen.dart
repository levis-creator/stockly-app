import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';

import '../cart/cart_cubit.dart';
import '../../../common/utils/currency.dart';
import '../../../common/utils/responsive.dart';

enum PaymentMethodType { cash, card, split }

class PaymentMethodsScreen extends StatefulWidget {
  const PaymentMethodsScreen({super.key});

  @override
  State<PaymentMethodsScreen> createState() => _PaymentMethodsScreenState();
}

class _PaymentMethodsScreenState extends State<PaymentMethodsScreen> {
  PaymentMethodType _selected = PaymentMethodType.cash;

  @override
  Widget build(BuildContext context) {
    final double total = context.select((CartCubit c) => c.state.total);
    return Scaffold(
      appBar: AppBar(leading: BackButton(onPressed: () => context.pop())),
      body: LayoutBuilder(builder: (context, constraints) {
        final double w = constraints.maxWidth;
        final bool stacked = isPhoneWidth(w);
        final Widget left = Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Payment Methods', style: Theme.of(context).textTheme.headlineSmall),
                  const SizedBox(height: 8),
                  Text('Choose payment method', style: Theme.of(context).textTheme.bodyMedium),
                  const SizedBox(height: 24),
                  Wrap(spacing: 16, runSpacing: 16, children: [
                    _MethodTile(
                      label: 'Cash',
                      icon: Icons.payments,
                      selected: _selected == PaymentMethodType.cash,
                      onTap: () => setState(() => _selected = PaymentMethodType.cash),
                    ),
                    _MethodTile(
                      label: 'Credit Card',
                      icon: Icons.credit_card,
                      selected: _selected == PaymentMethodType.card,
                      onTap: () => setState(() => _selected = PaymentMethodType.card),
                    ),
                    _MethodTile(
                      label: 'Split',
                      icon: Icons.pie_chart,
                      selected: _selected == PaymentMethodType.split,
                      onTap: () => setState(() => _selected = PaymentMethodType.split),
                    ),
                  ]),
                  const Spacer(),
                  SizedBox(
                    width: stacked ? double.infinity : 260,
                    child: FilledButton(
                      onPressed: () => _continue(context, _selected, total),
                      child: const Text('Continue'),
                    ),
                  ),
                ],
              );
        final Widget right = const _OrderSummarySidebar();
        return Padding(
          padding: const EdgeInsets.all(24),
          child: stacked ? Column(children: [Expanded(child: left), SizedBox(height: 340, child: right)]) : Row(children: [Expanded(child: left), right]),
        );
      }),
    );
  }

  void _continue(BuildContext context, PaymentMethodType selected, double total) async {
    switch (selected) {
      case PaymentMethodType.cash:
        // simple instant success
        await showDialog(
          context: context,
          builder: (_) => AlertDialog(
            title: const Text('Cash'),
            content: Text('Receive ${formatAmount(total)}'),
            actions: [
              TextButton(onPressed: () => Navigator.of(context).pop(), child: const Text('Close')),
            ],
          ),
        );
        if (context.mounted) context.pop();
        break;
      case PaymentMethodType.card:
        context.push('/pos/card');
        break;
      case PaymentMethodType.split:
        context.push('/pos/split');
        break;
    }
  }
}

class _MethodTile extends StatelessWidget {
  const _MethodTile({required this.label, required this.icon, required this.selected, required this.onTap});
  final String label;
  final IconData icon;
  final bool selected;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      child: Container(
        width: 220,
        height: 120,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(16),
          color: selected ? Theme.of(context).colorScheme.primary : Theme.of(context).colorScheme.surface,
          border: Border.all(color: Theme.of(context).colorScheme.outlineVariant),
        ),
        padding: const EdgeInsets.all(16),
        child: Row(children: [
          Icon(icon, size: 32, color: selected ? Theme.of(context).colorScheme.onPrimary : Theme.of(context).colorScheme.primary),
          const SizedBox(width: 12),
          Text(label, style: TextStyle(color: selected ? Theme.of(context).colorScheme.onPrimary : null, fontWeight: FontWeight.w600)),
        ]),
      ),
    );
  }
}

class _OrderSummarySidebar extends StatelessWidget {
  const _OrderSummarySidebar();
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
                child: ListView(
                  children: [
                    ...state.items.map((e) => ListTile(title: Text(e.name), trailing: Text('${e.qty}  ${formatAmount(e.price)}'))),
                  ],
                ),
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


