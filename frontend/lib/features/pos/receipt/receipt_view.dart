import 'package:flutter/material.dart';
import 'package:share_plus/share_plus.dart';

class ReceiptView extends StatelessWidget {
  const ReceiptView({super.key, required this.items, required this.subtotal, required this.discount, required this.tax, required this.total});
  final List<Map<String, Object>> items;
  final double subtotal;
  final double discount;
  final double tax;
  final double total;

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text('Receipt Preview', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w600)),
            const SizedBox(height: 12),
            Expanded(
              child: ListView(
                children: [
                  ...items.map((e) => ListTile(
                        dense: true,
                        visualDensity: VisualDensity.compact,
                        title: Text(e['name'] as String),
                        trailing: Text('£${(e['lineTotal'] as double).toStringAsFixed(2)}'),
                        subtitle: Text('x${e['qty']}  £${(e['price'] as double).toStringAsFixed(2)}'),
                      )),
                  const Divider(),
                  _row('Subtotal', subtotal),
                  _row('Discount', -discount),
                  _row('Tax', tax),
                  const Divider(),
                  _row('Total', total, isBold: true),
                ],
              ),
            ),
            const SizedBox(height: 8),
            Row(children: [
              Expanded(
                child: OutlinedButton.icon(
                  onPressed: () => Share.share('Stockly receipt: total £${total.toStringAsFixed(2)}'),
                  icon: const Icon(Icons.ios_share_outlined),
                  label: const Text('Share'),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: FilledButton.icon(
                  onPressed: () => Navigator.of(context).pop(true),
                  icon: const Icon(Icons.print_outlined),
                  label: const Text('Print'),
                ),
              ),
            ])
          ],
        ),
      ),
    );
  }

  Widget _row(String label, double amount, {bool isBold = false}) {
    final TextStyle style = TextStyle(fontWeight: isBold ? FontWeight.w600 : FontWeight.w400);
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [Text(label, style: style), Text('£${amount.toStringAsFixed(2)}', style: style)],
      ),
    );
  }
}


