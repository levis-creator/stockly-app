import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../data/repositories/product_repository.dart';
import '../cubit/product_list_cubit.dart';
import '../../../common/utils/responsive.dart';
import '../../../common/utils/currency.dart';

class ProductsScreen extends StatelessWidget {
  const ProductsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => ProductListCubit(ProductRepositoryBackend())..init(),
      child: const _ProductsBody(),
    );
  }
}

class _ProductsBody extends StatefulWidget {
  const _ProductsBody();
  @override
  State<_ProductsBody> createState() => _ProductsBodyState();
}

class _ProductsBodyState extends State<_ProductsBody> {
  final TextEditingController _c = TextEditingController();
  Map<String, dynamic>? _selected;
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Products'),
        actions: [
          IconButton(
            onPressed: () => _showAddProduct(context),
            icon: const Icon(Icons.add),
            tooltip: 'Add Product',
          ),
        ],
      ),
      body: LayoutBuilder(
        builder: (context, constraints) {
          final double w = constraints.maxWidth;
          final int gridCount = responsive<int>(
            width: w,
            phone: 2,
            tablet: 3,
            desktop: 4,
          );
          final bool phone = isPhoneWidth(w);
          final Widget topBar = Padding(
            padding: const EdgeInsets.all(12),
            child: Card(
              elevation: 1,
              clipBehavior: Clip.antiAlias,
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                child: phone
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          TextField(
                            controller: _c,
                            decoration: const InputDecoration(prefixIcon: Icon(Icons.search), hintText: 'Search products'),
                            onChanged: (v) => context.read<ProductListCubit>().search(v),
                          ),
                          const SizedBox(height: 12),
                          BlocBuilder<ProductListCubit, ProductListState>(
                            builder: (context, state) {
                              return SingleChildScrollView(
                                scrollDirection: Axis.horizontal,
                                child: Row(
                                  children: [
                                    for (final c in state.categories)
                                      Padding(
                                        padding: const EdgeInsets.only(right: 8),
                                        child: ChoiceChip(
                                          label: Text(c),
                                          selected: state.selectedCategory == c,
                                          onSelected: (_) => context.read<ProductListCubit>().setCategory(c),
                                        ),
                                      ),
                                  ],
                                ),
                              );
                            },
                          ),
                        ],
                      )
                    : Row(children: [
                        Expanded(
                          child: TextField(
                            controller: _c,
                            decoration: const InputDecoration(prefixIcon: Icon(Icons.search), hintText: 'Search products'),
                            onChanged: (v) => context.read<ProductListCubit>().search(v),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: BlocBuilder<ProductListCubit, ProductListState>(
                            builder: (context, state) {
                              return SingleChildScrollView(
                                scrollDirection: Axis.horizontal,
                                child: Row(
                                  children: [
                                    for (final c in state.categories)
                                      Padding(
                                        padding: const EdgeInsets.only(right: 8),
                                        child: ChoiceChip(
                                          label: Text(c),
                                          selected: state.selectedCategory == c,
                                          onSelected: (_) => context.read<ProductListCubit>().setCategory(c),
                                        ),
                                      ),
                                  ],
                                ),
                              );
                            },
                          ),
                        ),
                      ]),
              ),
            ),
          );

          final Widget grid = Expanded(
            child: BlocBuilder<ProductListCubit, ProductListState>(
              builder: (context, state) {
                if (state.loading && state.visibleItems.isEmpty) {
                  return const Center(child: CircularProgressIndicator());
                }
                if (state.visibleItems.isEmpty) {
                  return const Center(child: Text('No products'));
                }
                return GridView.count(
                  padding: const EdgeInsets.fromLTRB(16, 8, 16, 16),
                  crossAxisCount: gridCount,
                  crossAxisSpacing: 16,
                  mainAxisSpacing: 16,
                  children: [
                    for (final p in state.visibleItems)
                      _productTile(
                        context,
                        p,
                        p['name']?.toString() ?? 'Product',
                        (p['price'] is num) ? (p['price'] as num).toDouble() : double.tryParse(p['price']?.toString() ?? '') ?? 0,
                      ),
                  ],
                );
              },
            ),
          );

          final Widget pager = Padding(
            padding: const EdgeInsets.fromLTRB(12, 0, 12, 12),
            child: BlocBuilder<ProductListCubit, ProductListState>(
              builder: (context, state) {
                final totalPages = ((state.totalItems + state.pageSize - 1) / state.pageSize).floor();
                return Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Page ${state.page} of ${totalPages == 0 ? 1 : totalPages}'),
                    Row(children: [
                      OutlinedButton(
                        onPressed: state.page > 1 ? () => context.read<ProductListCubit>().setPage(state.page - 1) : null,
                        child: const Text('Prev'),
                      ),
                      const SizedBox(width: 8),
                      OutlinedButton(
                        onPressed: state.page < (totalPages == 0 ? 1 : totalPages)
                            ? () => context.read<ProductListCubit>().setPage(state.page + 1)
                            : null,
                        child: const Text('Next'),
                      ),
                    ]),
                  ],
                );
              },
            ),
          );

          final Widget left = Column(children: [topBar, grid, pager]);
          final Widget right = _selected == null
              ? const SizedBox.shrink()
              : ConstrainedBox(
                  constraints: BoxConstraints.tightFor(width: phone ? w : 360),
                  child: _ProductDetail(product: _selected!, onClose: () => setState(() => _selected = null)),
                );

          if (phone) {
            return Column(children: [Expanded(child: left), if (_selected != null) right]);
          }
          return Row(children: [Expanded(child: left), if (_selected != null) right]);
        },
      ),
    );
  }

  Future<void> _showAddProduct(BuildContext context) async {
    final formKey = GlobalKey<FormState>();
    final nameCtrl = TextEditingController();
    final skuCtrl = TextEditingController();
    final priceCtrl = TextEditingController();
    String? category;

    final cats = context.read<ProductListCubit>().state.categories.where((c) => c != 'All').toList();

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (ctx) {
        return Padding(
          padding: EdgeInsets.only(
            left: 16,
            right: 16,
            top: 16,
            bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
          ),
          child: Form(
            key: formKey,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Text('Add Product', style: Theme.of(ctx).textTheme.titleMedium),
                const SizedBox(height: 12),
                TextFormField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(labelText: 'Name'),
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
                ),
                const SizedBox(height: 8),
                TextFormField(
                  controller: skuCtrl,
                  decoration: const InputDecoration(labelText: 'SKU'),
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
                ),
                const SizedBox(height: 8),
                TextFormField(
                  controller: priceCtrl,
                  decoration: const InputDecoration(labelText: 'Price (£)'),
                  keyboardType: TextInputType.number,
                  validator: (v) => (double.tryParse(v ?? '') == null) ? 'Enter a number' : null,
                ),
                const SizedBox(height: 8),
                DropdownButtonFormField<String>(
                  value: category,
                  decoration: const InputDecoration(labelText: 'Category'),
                  items: cats.map((c) => DropdownMenuItem(value: c, child: Text(c))).toList(),
                  onChanged: (v) => category = v,
                  validator: (v) => (v == null || v.isEmpty) ? 'Select a category' : null,
                ),
                const SizedBox(height: 12),
                FilledButton(
                  onPressed: () async {
                    if (!formKey.currentState!.validate()) return;
                    
                    // Find product_category_id from existing products that match the category name
                    String? productCategoryId;
                    if (category != null) {
                      final allProducts = context.read<ProductListCubit>().state.allItems;
                      final productWithCategory = allProducts.firstWhere(
                        (p) => p['category']?.toString() == category,
                        orElse: () => <String, dynamic>{},
                      );
                      productCategoryId = productWithCategory['product_category_id']?.toString();
                    }
                    
                    final product = {
                      'id': skuCtrl.text.trim(),
                      'sku': skuCtrl.text.trim(),
                      'name': nameCtrl.text.trim(),
                      'description': '',
                      'price': double.parse(priceCtrl.text.trim()),
                      'category': category,
                      'product_category_id': productCategoryId,
                      'unit': 'pcs',
                      'is_active': true,
                    };
                    await context.read<ProductListCubit>().addProduct(product);
                    if (ctx.mounted) Navigator.of(ctx).pop();
                  },
                  child: const Text('Add'),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _productTile(BuildContext context, Map<String, dynamic> product, String name, double price) {
    return Card(
      elevation: 1,
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => setState(() => _selected = product),
        child: Padding(
          padding: const EdgeInsets.all(12),
          child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
            Expanded(
              child: Stack(children: [
                Positioned.fill(
                  child: DecoratedBox(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(12),
                      gradient: LinearGradient(
                        colors: [
                          Theme.of(context).colorScheme.surfaceContainerHigh,
                          Theme.of(context).colorScheme.surfaceContainerHighest,
                        ],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                    ),
                    child: const SizedBox.shrink(),
                  ),
                ),
                const Center(child: Icon(Icons.image, size: 48)),
                Positioned(
                  left: 8,
                  top: 8,
                  child: DecoratedBox(
                    decoration: BoxDecoration(
                      color: Theme.of(context).colorScheme.primaryContainer,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      child: Text(formatAmount(price), style: TextStyle(color: Theme.of(context).colorScheme.onPrimaryContainer, fontWeight: FontWeight.w600)),
                    ),
                  ),
                ),
                Positioned(
                  right: 8,
                  bottom: 8,
                  child: FilledButton.tonal(
                    onPressed: () => setState(() => _selected = product),
                    child: const Icon(Icons.info_outline),
                  ),
                ),
              ]),
            ),
            const SizedBox(height: 8),
            Text(name, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontWeight: FontWeight.w600)),
          ]),
        ),
      ),
    );
  }

}

class _ProductDetail extends StatelessWidget {
  const _ProductDetail({required this.product, required this.onClose});
  final Map<String, dynamic> product;
  final VoidCallback onClose;

  @override
  Widget build(BuildContext context) {
    final name = product['name']?.toString() ?? '';
    final sku = product['sku']?.toString() ?? '';
    final price = (product['price'] is num)
        ? (product['price'] as num).toDouble()
        : double.tryParse(product['price']?.toString() ?? '') ?? 0;
    final category = product['category']?.toString();
    final barcode = product['barcode']?.toString();
    final barcodeType = product['barcode_type']?.toString();
    final unit = product['unit']?.toString();
    final desc = product['description']?.toString();

    return Column(children: [
      Padding(
        padding: const EdgeInsets.all(12),
        child: Row(
          children: [
            Text('Product', style: Theme.of(context).textTheme.titleLarge),
            const Spacer(),
            IconButton(onPressed: onClose, icon: const Icon(Icons.close)),
          ],
        ),
      ),
      Expanded(
        child: ListView(
          padding: const EdgeInsets.all(12),
          children: [
            Card(
              elevation: 1,
              clipBehavior: Clip.antiAlias,
              child: SizedBox(
                height: 160,
                child: Stack(children: [
                  Positioned.fill(
                    child: DecoratedBox(
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          colors: [
                            Theme.of(context).colorScheme.surfaceContainerHigh,
                            Theme.of(context).colorScheme.surfaceContainerHighest,
                          ],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                      ),
                    ),
                  ),
                  const Center(child: Icon(Icons.image, size: 56)),
                  Positioned(
                    left: 8,
                    top: 8,
                    child: DecoratedBox(
                      decoration: BoxDecoration(
                        color: Theme.of(context).colorScheme.primaryContainer,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        child: Text(formatAmount(price), style: TextStyle(color: Theme.of(context).colorScheme.onPrimaryContainer, fontWeight: FontWeight.w600)),
                      ),
                    ),
                  ),
                ]),
              ),
            ),
            const SizedBox(height: 12),
            Text(name, style: Theme.of(context).textTheme.titleLarge),
            if (category != null && category.isNotEmpty) ...[
              const SizedBox(height: 8),
              Row(
                children: [
                  Icon(Icons.category, size: 18, color: Theme.of(context).colorScheme.primary),
                  const SizedBox(width: 8),
                  Text(
                    category,
                    style: Theme.of(context).textTheme.titleMedium?.copyWith(
                      color: Theme.of(context).colorScheme.primary,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ],
              ),
            ],
            const SizedBox(height: 16),
            // Standard Price Section
            Card(
              elevation: 0,
              color: Theme.of(context).colorScheme.surfaceContainerHighest,
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(Icons.attach_money, size: 20, color: Theme.of(context).colorScheme.primary),
                        const SizedBox(width: 8),
                        Text(
                          'Standard Price',
                          style: Theme.of(context).textTheme.labelLarge?.copyWith(
                            color: Theme.of(context).colorScheme.onSurfaceVariant,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      formatAmount(price),
                      style: Theme.of(context).textTheme.headlineMedium?.copyWith(
                        fontWeight: FontWeight.bold,
                        color: Theme.of(context).colorScheme.onSurface,
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            // Additional Information
            Wrap(spacing: 8, runSpacing: 8, children: [
              if (sku.isNotEmpty) Chip(label: Text('SKU: $sku')),
              if (unit != null && unit.isNotEmpty) Chip(label: Text('Unit: $unit')),
              if (barcode != null && barcode.isNotEmpty) Chip(label: Text('Barcode: $barcode')),
              if (barcodeType != null && barcodeType.isNotEmpty) Chip(label: Text('Type: $barcodeType')),
            ]),
            const SizedBox(height: 12),
            if (desc != null && desc.isNotEmpty) ...[
              Text('Description', style: Theme.of(context).textTheme.titleSmall),
              const SizedBox(height: 4),
              Text(desc, style: Theme.of(context).textTheme.bodyMedium),
            ],
          ],
        ),
      ),
    ]);
  }
}


