import 'package:flutter/material.dart';
import 'receive_screen.dart';
import 'adjust_screen.dart';
import 'transfer_screen.dart';
import 'stocktake_screen.dart';
import 'low_stock_screen.dart';

class InventoryScreen extends StatelessWidget {
  const InventoryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Inventory')),
      body: ListView(
        padding: const EdgeInsets.all(12),
        children: [
          Card(
            elevation: 1,
            clipBehavior: Clip.antiAlias,
            child: Column(
              children: [
                ListTile(
                  leading: const Icon(Icons.analytics_outlined),
                  title: const Text('Low Stock Dashboard'),
                  subtitle: const Text('Threshold indicators and reorder cues'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const LowStockScreen())),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.add_box_outlined),
                  title: const Text('Receive Stock'),
                  subtitle: const Text('Scan/search products and receive to this branch'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const ReceiveScreen())),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.tune_outlined),
                  title: const Text('Adjust Stock'),
                  subtitle: const Text('Increase/decrease with a reason'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const AdjustScreen())),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.sync_alt_outlined),
                  title: const Text('Transfer Between Branches'),
                  subtitle: const Text('Move stock from one branch to another'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const TransferScreen())),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.fact_check_outlined),
                  title: const Text('Stocktake'),
                  subtitle: const Text('Count → diff → apply adjustments'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const StocktakeScreen())),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}


