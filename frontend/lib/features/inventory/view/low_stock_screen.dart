import 'package:flutter/material.dart';

import '../../../app/di/injector.dart';
import '../../../data/local/local_db.dart';

class LowStockScreen extends StatelessWidget {
  const LowStockScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final db = sl<LocalDb>();
    return Scaffold(
      appBar: AppBar(title: const Text('Low Stock')),
      body: StreamBuilder<List<Map<String, dynamic>>>(
        stream: db.watchStocks(),
        builder: (context, snapshot) {
          final list = (snapshot.data ?? [])
              .where((s) => (s['on_hand'] as int? ?? 0) <= (s['reorder_level'] as int? ?? 5))
              .toList();
          if (list.isEmpty) return const Center(child: Text('All good — no low stock'));
          return ListView.separated(
            itemCount: list.length,
            separatorBuilder: (_, __) => const Divider(height: 1),
            itemBuilder: (c, i) {
              final s = list[i];
              return ListTile(
                leading: const Icon(Icons.warning_amber_outlined, color: Colors.orange),
                title: Text('Product ${s['product_id']}'),
                subtitle: Text('On hand: ${s['on_hand']} • Reorder ≤ ${(s['reorder_level'] as int? ?? 5)}'),
                trailing: const Text('Low'),
              );
            },
          );
        },
      ),
    );
  }
}


