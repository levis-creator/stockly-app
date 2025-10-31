import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cubit/inventory_receive_cubit.dart';
import '../../../common/widgets/scanner_sheet.dart';

class ReceiveScreen extends StatefulWidget {
  const ReceiveScreen({super.key});

  @override
  State<ReceiveScreen> createState() => _ReceiveScreenState();
}

class _ReceiveScreenState extends State<ReceiveScreen> {
  final TextEditingController _product = TextEditingController();
  final TextEditingController _branch = TextEditingController(text: 'default');
  final TextEditingController _qty = TextEditingController(text: '1');

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => InventoryReceiveCubit(),
      child: Scaffold(
        appBar: AppBar(title: const Text('Receive Stock')),
        body: Padding(
          padding: const EdgeInsets.all(16),
          child: BlocConsumer<InventoryReceiveCubit, InventoryReceiveState>(
            listener: (context, state) {
              if (state.error != null) {
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(state.error!)));
              }
            },
            builder: (context, state) {
              return Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  TextField(
                    decoration: InputDecoration(
                      labelText: 'Product ID / SKU',
                      suffixIcon: IconButton(
                        icon: const Icon(Icons.qr_code_scanner),
                        onPressed: () async {
                          final code = await showModalBottomSheet<String>(context: context, builder: (_) => const ScannerSheet(title: 'Scan Product'));
                          if (code != null) _product.text = code;
                        },
                      ),
                    ),
                    controller: _product,
                  ),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Branch ID'), controller: _branch),
                  const SizedBox(height: 12),
                  TextField(decoration: const InputDecoration(labelText: 'Quantity'), controller: _qty, keyboardType: TextInputType.number),
                  const Spacer(),
                  FilledButton(
                    onPressed: state.submitting
                        ? null
                        : () async {
                            final ok = await context.read<InventoryReceiveCubit>().receive(
                                  productId: _product.text.trim(),
                                  branchId: _branch.text.trim(),
                                  qty: int.tryParse(_qty.text.trim()) ?? 1,
                                );
                            if (ok && mounted) Navigator.of(context).pop(true);
                          },
                    child: state.submitting ? const CircularProgressIndicator.adaptive() : const Text('Receive'),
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


