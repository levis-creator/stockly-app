import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cart/cart_cubit.dart';
import '../../../common/utils/currency.dart';
import '../../../common/payments/payment_processor.dart';

class CardEntryDialog extends StatefulWidget {
  const CardEntryDialog({super.key});

  @override
  State<CardEntryDialog> createState() => _CardEntryDialogState();
}

class _CardEntryDialogState extends State<CardEntryDialog> {
  final TextEditingController numberCtrl = TextEditingController();
  final TextEditingController expiryCtrl = TextEditingController();
  final TextEditingController cvvCtrl = TextEditingController();
  bool loading = false;

  @override
  Widget build(BuildContext context) {
    final total = context.select((CartCubit c) => c.state.total);
    return Dialog(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
          Text('Enter Credit Card', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 12),
          TextField(decoration: const InputDecoration(prefixIcon: Icon(Icons.credit_card), hintText: '**** **** **** ****'), controller: numberCtrl),
          const SizedBox(height: 12),
          Row(children: [
            Expanded(child: TextField(controller: expiryCtrl, decoration: const InputDecoration(labelText: 'Expiry date', hintText: '12/26'))),
            const SizedBox(width: 12),
            Expanded(child: TextField(controller: cvvCtrl, decoration: const InputDecoration(labelText: 'CVV'))),
          ]),
          const SizedBox(height: 16),
          Align(
            alignment: Alignment.centerRight,
            child: FilledButton(
              onPressed: loading ? null : () async {
                setState(() => loading = true);
                final PaymentResult res = await paymentProcessor.charge(method: PaymentMethod.card, amount: total);
                if (!mounted) return;
                setState(() => loading = false);
                if (res.success) {
                  Navigator.of(context).pop(true);
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Charged ${formatAmount(total)}')));
                } else {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(res.message ?? 'Card declined')));
                }
              },
              child: loading ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2)) : const Text('Confirm'),
            ),
          )
        ]),
      ),
    );
  }
}


