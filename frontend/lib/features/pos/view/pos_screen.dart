import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../cart/cart_cubit.dart';
import '../receipt/receipt_view.dart';
import '../../../common/widgets/scanner_sheet.dart';
import '../../../app/di/injector.dart';
import '../../../data/sync/sync_manager.dart';
import '../../../common/utils/currency.dart';
import 'package:go_router/go_router.dart';
import '../../../common/utils/responsive.dart';
import '../../../data/repositories/product_repository.dart';
import '../../../data/api/api_client.dart';

class PosScreen extends StatelessWidget {
  const PosScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (_) => CartCubit(),
      child: const _PosBody(),
    );
  }
}

class _PosBody extends StatefulWidget {
  const _PosBody();
  @override
  State<_PosBody> createState() => _PosBodyState();
}

class _PosBodyState extends State<_PosBody> {
  final ProductRepositoryBackend _repo = ProductRepositoryBackend();
  StreamSubscription? _sub;
  List<Map<String, dynamic>> _allProducts = const [];
  List<String> _categories = const ['All'];
  String _selectedCategory = 'All';
  int _currentPage = 1;
  static const int _pageSize = 12; // Products per page

  @override
  void initState() {
    super.initState();
    _initProducts();
  }

  Future<void> _initProducts() async {
    _sub?.cancel();
    _sub = _repo.streamAll().listen((items) {
      final cats = <String>{'All'};
      for (final it in items) {
        final c = (it['category'] ?? '').toString();
        if (c.isNotEmpty) cats.add(c);
      }
      setState(() {
        _allProducts = items;
        _categories = cats.toList();
        if (!_categories.contains(_selectedCategory)) {
          _selectedCategory = 'All';
        }
        // Reset to page 1 when products change
        _currentPage = 1;
      });
    });
  }

  @override
  void dispose() {
    _sub?.cancel();
    _repo.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('POS')),
      body: LayoutBuilder(builder: (context, constraints) {
        final double w = constraints.maxWidth;
        final bool stacked = isPhoneWidth(w);
        final int gridCount = responsive<int>(
          width: w,
          phone: 2,
          tablet: 3,
          desktop: 4,
        );
        final Widget left = Column(
              children: [
                Padding(
                  padding: const EdgeInsets.all(12),
                  child: Card(
                    elevation: 1,
                    clipBehavior: Clip.antiAlias,
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                      child: Row(children: [
                        OutlinedButton.icon(
                          onPressed: () async {
                            final code = await showModalBottomSheet<String>(context: context, builder: (_) => const ScannerSheet());
                            if (code != null && context.mounted) {
                              // Search for product by barcode in the current products list
                              final products = _allProducts;
                              final product = products.firstWhere(
                                (p) => p['barcode']?.toString() == code || p['sku']?.toString() == code,
                                orElse: () => <String, dynamic>{},
                              );
                              
                              if (product.isNotEmpty) {
                                final name = product['name']?.toString() ?? 'Product';
                                final price = (product['price'] is num) 
                                    ? (product['price'] as num).toDouble() 
                                    : double.tryParse(product['price']?.toString() ?? '') ?? 0.0;
                                final id = product['id']?.toString() ?? product['sku']?.toString() ?? code;
                                context.read<CartCubit>().add(CartItem(id: id, name: name, price: price));
                              } else {
                                // If not found in local cache, try API lookup (only if online)
                                try {
                                  final apiClient = ApiClient();
                                  final response = await apiClient.get('/products/barcode/find?barcode=$code', auth: true);
                                  final productData = response['data'];
                                  if (productData != null) {
                                    // Check if it's a variant (has parent_product field) or a product
                                    final isVariant = productData['parent_product'] != null;
                                    
                                    Map<String, dynamic> transformed;
                                    if (isVariant) {
                                      // Transform variant directly
                                      transformed = _repo.transformVariant(productData);
                                    } else {
                                      // Transform product (which may have variants)
                                      final transformedResult = _repo.transformProduct(productData);
                                      if (transformedResult is List) {
                                        // Product with variants, take first variant
                                        transformed = transformedResult.isNotEmpty 
                                            ? transformedResult.first as Map<String, dynamic>
                                            : <String, dynamic>{};
                                      } else {
                                        transformed = transformedResult as Map<String, dynamic>;
                                      }
                                    }
                                    
                                    if (transformed.isNotEmpty) {
                                      final name = transformed['name']?.toString() ?? 'Product';
                                      final price = (transformed['price'] is num) 
                                          ? (transformed['price'] as num).toDouble() 
                                          : double.tryParse(transformed['price']?.toString() ?? '') ?? 0.0;
                                      final id = transformed['id']?.toString() ?? code;
                                      context.read<CartCubit>().add(CartItem(id: id, name: name, price: price));
                                    } else {
                                      if (context.mounted) {
                                        ScaffoldMessenger.of(context).showSnackBar(
                                          SnackBar(content: Text('Product not found for barcode: $code')),
                                        );
                                      }
                                    }
                                  }
                                } catch (e) {
                                  if (context.mounted) {
                                    // Check if it's a network error vs other error
                                    final isNetworkError = e.toString().contains('Failed host lookup') ||
                                        e.toString().contains('SocketException') ||
                                        e.toString().contains('Network is unreachable') ||
                                        (e is ApiError && e.statusCode == 0);
                                    
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text(isNetworkError 
                                            ? 'Product not found in cache. Please check your connection or add the product manually.'
                                            : 'Failed to find product: $code'),
                                      ),
                                    );
                                  }
                                }
                              }
                            }
                          },
                          icon: const Icon(Icons.qr_code_scanner),
                          label: const Text('Scan'),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: SingleChildScrollView(
                            scrollDirection: Axis.horizontal,
                            child: Row(
                              children: [
                                for (final String c in _categories)
                                  Padding(
                                    padding: const EdgeInsets.only(right: 8),
                                    child: ChoiceChip(
                                      label: Text(c),
                                      selected: _selectedCategory == c,
                                      onSelected: (_) => setState(() {
                                        _selectedCategory = c;
                                        _currentPage = 1; // Reset to page 1 when category changes
                                      }),
                                    ),
                                  ),
                              ],
                            ),
                          ),
                        ),
                      ]),
                    ),
                  ),
                ),
                Expanded(
                  child: BlocBuilder<CartCubit, CartState>(
                    builder: (context, state) {
                      // Filter products by selected category
                      final filtered = _allProducts.where((p) => _selectedCategory == 'All' || p['category'] == _selectedCategory).toList()
                        ..sort((a, b) => a['name'].toString().compareTo(b['name'].toString()));
                      
                      if (filtered.isEmpty) {
                        return Center(
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Icon(Icons.inventory_2_outlined, size: 64, color: Theme.of(context).colorScheme.outline),
                              const SizedBox(height: 16),
                              Text('No products available', style: Theme.of(context).textTheme.titleLarge),
                              const SizedBox(height: 8),
                              Text(
                                _allProducts.isEmpty 
                                    ? 'Loading products from server...\nCheck your connection and try again.'
                                    : 'No products found in the selected category.',
                                textAlign: TextAlign.center,
                                style: Theme.of(context).textTheme.bodyMedium?.copyWith(color: Theme.of(context).colorScheme.outline),
                              ),
                            ],
                          ),
                        );
                      }
                      
                      // Calculate pagination
                      final totalItems = filtered.length;
                      final totalPages = ((totalItems + _pageSize - 1) / _pageSize).floor();
                      final startIndex = (_currentPage - 1) * _pageSize;
                      final endIndex = (startIndex + _pageSize).clamp(0, totalItems);
                      final paginatedProducts = filtered.sublist(startIndex, endIndex);
                      
                      // Ensure current page is valid
                      final validPage = _currentPage.clamp(1, totalPages == 0 ? 1 : totalPages);
                      if (_currentPage != validPage) {
                        WidgetsBinding.instance.addPostFrameCallback((_) {
                          setState(() => _currentPage = validPage);
                        });
                      }
                      
                      return Column(
                        children: [
                          Expanded(
                            child: GridView.count(
                              padding: const EdgeInsets.fromLTRB(16, 8, 16, 16),
                              crossAxisCount: gridCount,
                              crossAxisSpacing: 16,
                              mainAxisSpacing: 16,
                              children: [
                                for (final p in paginatedProducts)
                                  _productTile(
                                    context,
                                    p,
                                    p['name']?.toString() ?? 'Product',
                                    (p['price'] is num) ? (p['price'] as num).toDouble() : double.tryParse(p['price']?.toString() ?? '') ?? 0,
                                  ),
                              ],
                            ),
                          ),
                          // Pagination controls
                          if (totalPages > 1)
                            Padding(
                              padding: const EdgeInsets.fromLTRB(12, 0, 12, 12),
                              child: Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text('Page $_currentPage of ${totalPages == 0 ? 1 : totalPages} (${totalItems} products)'),
                                  Row(children: [
                                    OutlinedButton(
                                      onPressed: _currentPage > 1 
                                          ? () => setState(() => _currentPage--) 
                                          : null,
                                      child: const Text('Prev'),
                                    ),
                                    const SizedBox(width: 8),
                                    OutlinedButton(
                                      onPressed: _currentPage < totalPages
                                          ? () => setState(() => _currentPage++)
                                          : null,
                                      child: const Text('Next'),
                                    ),
                                  ]),
                                ],
                              ),
                            ),
                        ],
                      );
                    },
                  ),
                ),
              ],
            );
        final Widget right = ConstrainedBox(
          constraints: BoxConstraints.tightFor(width: stacked ? w : 360),
          child: Column(children: [
              Expanded(
                child: BlocBuilder<CartCubit, CartState>(
                  builder: (context, state) {
                    if (state.items.isEmpty) {
                      return Padding(
                        padding: const EdgeInsets.all(24),
                        child: Center(
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Icon(Icons.shopping_bag_outlined, size: 56, color: Theme.of(context).colorScheme.outline),
                              const SizedBox(height: 12),
                              Text('No items yet', style: Theme.of(context).textTheme.titleMedium),
                              const SizedBox(height: 4),
                              Text('Scan or tap a product to add to the order', textAlign: TextAlign.center, style: Theme.of(context).textTheme.bodyMedium?.copyWith(color: Theme.of(context).colorScheme.outline)),
                            ],
                          ),
                        ),
                      );
                    }
                    return ListView(
                      padding: const EdgeInsets.all(12),
                      children: [
                        Text('Current Order', style: Theme.of(context).textTheme.titleLarge),
                        const SizedBox(height: 8),
                        ...state.items.map((e) => AnimatedSwitcher(
                              duration: const Duration(milliseconds: 200),
                              switchInCurve: Curves.easeOut,
                              switchOutCurve: Curves.easeIn,
                              child: ListTile(
                                key: ValueKey(e.id),
                                contentPadding: const EdgeInsets.symmetric(horizontal: 8),
                                title: Text(e.name, maxLines: 1, overflow: TextOverflow.ellipsis),
                                subtitle: Text('${e.qty} × ${formatAmount(e.price)} • ${formatAmount(e.lineTotal)}'),
                                trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                                  IconButton(onPressed: () => context.read<CartCubit>().dec(e.id), icon: const Icon(Icons.remove_circle_outline)),
                                  Text('${e.qty}'),
                                  IconButton(onPressed: () => context.read<CartCubit>().add(e), icon: const Icon(Icons.add_circle_outline)),
                                ]),
                                onTap: () => _editLine(context, e),
                              ),
                            )),
                        const SizedBox(height: 8),
                        Card(
                          elevation: 0,
                          color: Theme.of(context).colorScheme.surfaceContainerHighest,
                          child: Column(
                            children: [
                              ListTile(title: const Text('Subtotal'), trailing: Text(formatAmount(state.subtotal))),
                              ListTile(title: const Text('Discount'), trailing: Text('-${formatAmount(state.discount)}')),
                              ListTile(title: const Text('Tax (20%)'), trailing: Text(formatAmount(state.tax))),
                              const Divider(height: 1),
                              ListTile(title: const Text('Total', style: TextStyle(fontWeight: FontWeight.w700)), trailing: Text(formatAmount(state.total), style: const TextStyle(fontWeight: FontWeight.w700))),
                            ],
                          ),
                        ),
                      ],
                    );
                  },
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(12),
                child: BlocBuilder<CartCubit, CartState>(builder: (context, state) {
                  return SizedBox(
                    width: double.infinity,
                    child: FilledButton(
                      onPressed: state.items.isEmpty ? null : () => context.push('/pos/methods'),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.payment),
                          const SizedBox(width: 8),
                          Text(state.items.isEmpty ? 'Continue' : 'Continue • ${formatAmount(state.total)}'),
                        ],
                      ),
                    ),
                  );
                }),
              )
            ]),
        );
        if (stacked) {
          return Column(children: [Expanded(child: left), SizedBox(height: 360, child: right)]);
        }
        return Row(children: [Expanded(child: left), right]);
      }),
    );
  }

  Widget _productTile(BuildContext context, Map<String, dynamic> product, String name, double price) {
    return Card(
      elevation: 1,
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () {
          final id = product['id']?.toString() ?? product['sku']?.toString() ?? name;
          context.read<CartCubit>().add(CartItem(id: id, name: name, price: price));
        },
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
                    onPressed: () {
                      final id = product['id']?.toString() ?? product['sku']?.toString() ?? name;
                      context.read<CartCubit>().add(CartItem(id: id, name: name, price: price));
                    },
                    child: const Icon(Icons.add),
                  ),
                ),
              ]),
            ),
            const SizedBox(height: 8),
            Text(name, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(fontWeight: FontWeight.w600)),
            // Display variant attributes as chips
            if (product['is_variant'] == true)
              Builder(
                builder: (context) {
                  final attributeValues = product['attribute_values'] as List?;
                  if (attributeValues != null && attributeValues.isNotEmpty) {
                    return Padding(
                      padding: const EdgeInsets.only(top: 4),
                      child: Wrap(
                        spacing: 4,
                        runSpacing: 4,
                        children: attributeValues.map<Widget>((attr) {
                          if (attr is Map<String, dynamic>) {
                            final attrName = attr['attribute_name']?.toString() ?? '';
                            final attrValue = attr['value']?.toString() ?? '';
                            if (attrName.isNotEmpty && attrValue.isNotEmpty) {
                              return Chip(
                                label: Text('$attrName: $attrValue', style: TextStyle(fontSize: 11)),
                                padding: EdgeInsets.zero,
                                visualDensity: VisualDensity.compact,
                                materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                              );
                            }
                          }
                          return const SizedBox.shrink();
                        }).toList(),
                      ),
                    );
                  }
                  return const SizedBox.shrink();
                },
              ),
          ]),
        ),
      ),
    );
  }

  Future<void> _editLine(BuildContext context, CartItem item) async {
    final tier = ValueNotifier(item.tier);
    final discountCtrl = TextEditingController(text: item.lineDiscount.toStringAsFixed(2));
    await showModalBottomSheet(
      context: context,
      builder: (_) => Padding(
        padding: const EdgeInsets.all(16),
        child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
          Text('Edit ${item.name}', style: Theme.of(context).textTheme.titleMedium),
          const SizedBox(height: 12),
          Row(children: [
            const Text('Tier:'),
            const SizedBox(width: 12),
            ValueListenableBuilder<PriceTier>(
              valueListenable: tier,
              builder: (_, v, __) => DropdownButton<PriceTier>(
                value: v,
                onChanged: (nv) => tier.value = nv ?? PriceTier.standard,
                items: const [
                  DropdownMenuItem(value: PriceTier.standard, child: Text('Standard')),
                  DropdownMenuItem(value: PriceTier.tier2, child: Text('Tier 2 (-10%)')),
                ],
              ),
            ),
          ]),
          const SizedBox(height: 12),
          TextField(controller: discountCtrl, decoration: const InputDecoration(labelText: 'Line discount (£)'), keyboardType: TextInputType.number),
          const SizedBox(height: 12),
          FilledButton(
            onPressed: () {
              context.read<CartCubit>().setTier(item.id, tier.value);
              final ok = context.read<CartCubit>().setLineDiscount(item.id, double.tryParse(discountCtrl.text) ?? 0);
              if (!ok) {
                final msg = context.read<CartCubit>().state.validationError ?? 'Invalid discount';
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
              }
              Navigator.of(context).pop();
            },
            child: const Text('Apply'),
          )
        ]),
      ),
    );
  }

  Future<void> _showPayment(BuildContext context, double total) async {
    // enqueue a mock checkout so offline banner appears
    await sl<SyncManager>().enqueueCheckout({'total': total});
    await showDialog(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text('Mock Payment'),
        content: Text('Charge total ${formatAmount(total)}'),
        actions: [
          TextButton(onPressed: () => Navigator.of(context).pop(), child: const Text('Cancel')),
          FilledButton(onPressed: () => Navigator.of(context).pop(), child: const Text('Confirm')),
        ],
      ),
    );
    if (context.mounted) {
      final cart = context.read<CartCubit>().state;
      await showModalBottomSheet(
        context: context,
        isScrollControlled: true,
        builder: (_) => ReceiptView(
          items: cart.items
              .map((e) => {
                    'name': e.name,
                    'qty': e.qty,
                    'price': e.price,
                    'lineTotal': e.lineTotal,
                  })
              .toList(),
          subtotal: cart.subtotal,
          discount: cart.discount,
          tax: cart.tax,
          total: cart.total,
        ),
      );
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Payment Success (mock)')));
        context.read<CartCubit>().clear();
      }
    }
  }
}


