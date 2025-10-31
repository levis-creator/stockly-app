import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cubit/stocktake_cubit.dart';

class StocktakeScreen extends StatefulWidget {
  const StocktakeScreen({super.key});

  @override
  State<StocktakeScreen> createState() => _StocktakeScreenState();
}

class _StocktakeScreenState extends State<StocktakeScreen> {
  final List<Map<String, dynamic>> _counts = [];
  final TextEditingController _product = TextEditingController();
  final TextEditingController _qty = TextEditingController(text: '1');

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => StocktakeCubit(),
      child: Scaffold(
        appBar: AppBar(title: const Text('Stocktake')),
        body: Column(children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(children: [
              Expanded(child: TextField(controller: _product, decoration: const InputDecoration(labelText: 'Product ID / SKU'))),
              const SizedBox(width: 12),
              SizedBox(width: 100, child: TextField(controller: _qty, decoration: const InputDecoration(labelText: 'Qty'), keyboardType: TextInputType.number)),
              const SizedBox(width: 12),
              FilledButton(
                onPressed: () {
                  setState(() {
                    _counts.add({'id': _product.text.trim(), 'qty': int.tryParse(_qty.text.trim()) ?? 1});
                    _product.clear();
                    _qty.text = '1';
                  });
                },
                child: const Text('Add'),
              )
            ]),
          ),
          Expanded(
            child: ListView.separated(
              itemCount: _counts.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (c, i) => ListTile(title: Text(_counts[i]['id']), trailing: Text('x${_counts[i]['qty']}')),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: BlocConsumer<StocktakeCubit, StocktakeState>(
              listener: (context, state) {
                if (state.error != null) {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(state.error!)));
                }
              },
              builder: (context, state) => FilledButton(
                onPressed: _counts.isEmpty || state.submitting
                    ? null
                    : () async {
                        final ok = await context.read<StocktakeCubit>().applyCounts(_counts);
                        if (ok && mounted) Navigator.of(context).pop(true);
                      },
                child: state.submitting ? const CircularProgressIndicator.adaptive() : const Text('Apply Adjustments'),
              ),
            ),
          )
        ]),
      ),
    );
  }
}


