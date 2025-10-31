import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cubit/inventory_adjust_cubit.dart';

class AdjustScreen extends StatefulWidget {
  const AdjustScreen({super.key});

  @override
  State<AdjustScreen> createState() => _AdjustScreenState();
}

class _AdjustScreenState extends State<AdjustScreen> {
  final TextEditingController _product = TextEditingController();
  final TextEditingController _branch = TextEditingController(text: 'default');
  final TextEditingController _delta = TextEditingController(text: '1');
  final TextEditingController _reason = TextEditingController(text: 'correction');

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => InventoryAdjustCubit(),
      child: Scaffold(
        appBar: AppBar(title: const Text('Adjust Stock')),
        body: Padding(
          padding: const EdgeInsets.all(16),
          child: BlocConsumer<InventoryAdjustCubit, InventoryAdjustState>(
            listener: (context, state) {
              if (state.error != null) {
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(state.error!)));
              }
            },
            builder: (context, state) {
              return Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  TextField(decoration: const InputDecoration(labelText: 'Product ID / SKU'), controller: _product),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Branch ID'), controller: _branch),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Delta (+/-)'), controller: _delta, keyboardType: TextInputType.number),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Reason'), controller: _reason),
                  const Spacer(),
                  FilledButton(
                    onPressed: state.submitting
                        ? null
                        : () async {
                            final ok = await context.read<InventoryAdjustCubit>().adjust(
                                  productId: _product.text.trim(),
                                  branchId: _branch.text.trim(),
                                  delta: int.tryParse(_delta.text.trim()) ?? 0,
                                  reason: _reason.text.trim(),
                                );
                            if (ok && mounted) Navigator.of(context).pop(true);
                          },
                    child: state.submitting ? const CircularProgressIndicator.adaptive() : const Text('Apply Adjustment'),
                  )
                ],
              );
            },
          ),
        ),
      ),
    );
  }
}


