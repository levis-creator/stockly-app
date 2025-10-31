import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../../auth/cubit/feature_gate_cubit.dart';

class SalesScreen extends StatelessWidget {
  const SalesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final sales = List.generate(10, (i) => {
          'id': '#S${1000 + i}',
          'total': 9.48 + i,
          'date': DateTime.now().subtract(Duration(days: i)),
        });
    return Scaffold(
      appBar: AppBar(title: const Text('Sales')),
      body: ListView.separated(
        itemCount: sales.length,
        separatorBuilder: (_, __) => const Divider(height: 1),
        itemBuilder: (c, i) {
          final s = sales[i];
          return ListTile(
            title: Text(s['id'].toString()),
            subtitle: Text((s['date'] as DateTime).toLocal().toString()),
            trailing: Text('£${(s['total'] as double).toStringAsFixed(2)}'),
            onTap: () => Navigator.of(c).push(MaterialPageRoute(builder: (_) => _SaleDetail(sale: s))),
          );
        },
      ),
    );
  }
}

class _SaleDetail extends StatelessWidget {
  const _SaleDetail({required this.sale});
  final Map<String, Object> sale;

  @override
  Widget build(BuildContext context) {
    final canRefund = context.select<FeatureGateCubit, bool>((c) => c.state.hasRole('manager') || c.state.hasRole('company_admin'));
    return Scaffold(
      appBar: AppBar(title: Text('Sale ${sale['id']}')),
      body: Column(children: [
        ListTile(title: const Text('Total'), trailing: Text('£${(sale['total'] as double).toStringAsFixed(2)}')),
        const Spacer(),
        Padding(
          padding: const EdgeInsets.all(16),
          child: FilledButton.icon(
            onPressed: !canRefund
                ? null
                : () async {
                    final ok = await showDialog<bool>(
                      context: context,
                      builder: (dialogContext) => AlertDialog(
                        title: const Text('Refund'),
                        content: const Text('Refund this sale?'),
                        actions: [
                          TextButton(onPressed: () => Navigator.pop(dialogContext, false), child: const Text('Cancel')),
                          FilledButton(onPressed: () => Navigator.pop(dialogContext, true), child: const Text('Confirm')),
                        ],
                      ),
                    );
                    if (ok == true && context.mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Refund requested (mock)')));
                      Navigator.of(context).pop();
                    }
                  },
            icon: const Icon(Icons.undo),
            label: const Text('Refund'),
          ),
        )
      ]),
    );
  }
}


