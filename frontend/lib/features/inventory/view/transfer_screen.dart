import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cubit/inventory_transfer_cubit.dart';

class TransferScreen extends StatefulWidget {
  const TransferScreen({super.key});

  @override
  State<TransferScreen> createState() => _TransferScreenState();
}

class _TransferScreenState extends State<TransferScreen> {
  final TextEditingController _product = TextEditingController();
  final TextEditingController _from = TextEditingController(text: 'A');
  final TextEditingController _to = TextEditingController(text: 'B');
  final TextEditingController _qty = TextEditingController(text: '1');

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => InventoryTransferCubit(),
      child: Scaffold(
        appBar: AppBar(title: const Text('Transfer Stock')),
        body: Padding(
          padding: const EdgeInsets.all(16),
          child: BlocConsumer<InventoryTransferCubit, InventoryTransferState>(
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
                  TextField(decoration: const InputDecoration(labelText: 'From Branch'), controller: _from),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'To Branch'), controller: _to),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Quantity'), controller: _qty, keyboardType: TextInputType.number),
                  const Spacer(),
                  FilledButton(
                    onPressed: state.submitting
                        ? null
                        : () async {
                            final ok = await context.read<InventoryTransferCubit>().transfer(
                                  productId: _product.text.trim(),
                                  fromBranch: _from.text.trim(),
                                  toBranch: _to.text.trim(),
                                  qty: int.tryParse(_qty.text.trim()) ?? 1,
                                );
                            if (ok && mounted) Navigator.of(context).pop(true);
                          },
                    child: state.submitting ? const CircularProgressIndicator.adaptive() : const Text('Transfer'),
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


