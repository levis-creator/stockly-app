import 'dart:async';

import '../local/local_db.dart';
import '../api/api_client.dart';
import '../../app/di/injector.dart';

abstract class ProductRepository {
  Stream<List<Map<String, dynamic>>> streamAll();
  Future<void> seedDemoIfEmpty();
  Future<void> searchAndCache(String query);
  Future<void> create(Map<String, dynamic> product);
}

class ProductRepositoryBackend implements ProductRepository {
  ProductRepositoryBackend({ApiClient? apiClient}) : _apiClient = apiClient ?? ApiClient();
  final ApiClient _apiClient;
  final StreamController<List<Map<String, dynamic>>> _productsController = StreamController<List<Map<String, dynamic>>>.broadcast();
  List<Map<String, dynamic>> _cachedProducts = [];
  Timer? _refreshTimer;

  @override
  Stream<List<Map<String, dynamic>>> streamAll() {
    print('=== ProductRepository.streamAll() called ===');
    print('Cached products: ${_cachedProducts.length}');
    
    // Emit cached products immediately if available (for offline support)
    if (_cachedProducts.isNotEmpty) {
      print('✓ Emitting ${_cachedProducts.length} cached products immediately');
      _productsController.add(_cachedProducts);
    } else {
      print('⚠ No cached products available');
    }
    
    print('Starting initial product fetch...');
    _refreshProducts();
    
    // Refresh products every 30 seconds
    _refreshTimer?.cancel();
    _refreshTimer = Timer.periodic(const Duration(seconds: 30), (_) {
      print('=== Periodic refresh (30s) ===');
      _refreshProducts();
    });
    
    print('✓ Stream setup complete. Timer active: ${_refreshTimer != null}');
    return _productsController.stream;
  }

  Future<void> _refreshProducts() async {
    try {
      print('=== Fetching products from API ===');
      print('Endpoint: /products');
      print('Cache before fetch: ${_cachedProducts.length} products');
      
      final response = await _apiClient.get('/products', auth: true);
      
      print('API Response received');
      print('Response keys: ${response.keys}');
      print('Response has "success": ${response.containsKey('success')}');
      print('Response has "data": ${response.containsKey('data')}');
      
      final dynamic data = response['data'];
      print('Data type: ${data.runtimeType}');
      
      if (data is List) {
        print('✓ Data is a List with ${data.length} items');
        
        if (data.isEmpty) {
          print('⚠ API returned empty list. Using cached products: ${_cachedProducts.length}');
          _productsController.add(_cachedProducts);
          return;
        }
        
        // Log first product structure for debugging
        if (data.isNotEmpty) {
          print('Sample product structure:');
          final sample = data.first;
          if (sample is Map) {
            print('  Keys: ${sample.keys.toList()}');
            print('  Has product_category: ${sample.containsKey('product_category')}');
            print('  Has current_price: ${sample.containsKey('current_price')}');
            if (sample.containsKey('product_category')) {
              print('  product_category type: ${sample['product_category'].runtimeType}');
            }
            if (sample.containsKey('current_price')) {
              print('  current_price type: ${sample['current_price'].runtimeType}');
            }
          }
        }
        
        final allProducts = <Map<String, dynamic>>[];
        
        for (final product in data) {
          final transformed = transformProduct(product);
          
          if (transformed is List) {
            // Product had variants, add each variant
            final variants = transformed
                .where((item) => item is Map<String, dynamic> &&
                    item.isNotEmpty &&
                    (item['name']?.toString().isNotEmpty ?? false) &&
                    (item['is_active'] == true || item['is_active'] == null))
                .cast<Map<String, dynamic>>()
                .toList();
            allProducts.addAll(variants);
            if (variants.isEmpty && transformed.isNotEmpty) {
              print('⚠ Variant transformation returned empty for product: ${product.toString().substring(0, 100)}...');
            }
          } else if (transformed is Map<String, dynamic>) {
            // Regular product (no variants)
            if (transformed.isNotEmpty &&
                (transformed['name']?.toString().isNotEmpty ?? false) &&
                (transformed['is_active'] == true || transformed['is_active'] == null)) {
              allProducts.add(transformed);
            } else {
              print('⚠ Product transformation returned empty: ${product.toString().substring(0, 100)}...');
            }
          } else {
            print('⚠ Product transformation returned unexpected type: ${transformed.runtimeType}');
          }
        }
        
        final products = allProducts;
        print('✓ Transformed ${data.length} products to ${products.length} valid items (products + variants)');
        
        if (products.isEmpty && data.isNotEmpty) {
          print('⚠ WARNING: All products were filtered out!');
          print('Sample original product: ${data.first}');
          final sampleTransformed = transformProduct(data.first);
          print('Sample transformed product: $sampleTransformed');
        }
        
        _cachedProducts = products;
        print('✓ Cache updated: ${_cachedProducts.length} products');
        _productsController.add(products);
        print('✓ Products emitted to stream: ${products.length}');
      } else {
        // If data is not a list, emit cached products or empty
        print('✗ Data is not a List. Type: ${data.runtimeType}');
        print('Data value: $data');
        print('Falling back to cached products: ${_cachedProducts.length}');
        _productsController.add(_cachedProducts);
      }
    } catch (e, stackTrace) {
      // If fetch fails, return cached products or empty list
      print('✗ ERROR fetching products: $e');
      print('Error type: ${e.runtimeType}');
      print('Stack trace: $stackTrace');
      print('Using cached products: ${_cachedProducts.length}');
      _productsController.add(_cachedProducts);
    }
  }

  dynamic transformProduct(dynamic product) {
    if (product is! Map<String, dynamic>) {
      print('⚠ transformProduct: product is not a Map, type: ${product.runtimeType}');
      return {};
    }

    // Check if product has variants
    final variants = product['variants'];
    final hasVariants = product['has_variants'] == true || 
        (variants is List && (variants as List).isNotEmpty);

    // If product has variants, flatten them into separate items
    if (hasVariants && variants is List) {
      final variantList = <Map<String, dynamic>>[];
      
      // Get parent product category for inheritance
      final productCategory = product['product_category'];
      final categoryName = (productCategory is Map && productCategory['name'] != null)
          ? productCategory['name'].toString()
          : '';
      
      for (final variant in variants) {
        if (variant is! Map<String, dynamic>) continue;
        
        // Extract price from variant current_price.selling_price
        final variantPrice = variant['current_price'];
        double price = 0.0;
        if (variantPrice is Map && variantPrice['selling_price'] != null) {
          price = (variantPrice['selling_price'] is num)
              ? (variantPrice['selling_price'] as num).toDouble()
              : double.tryParse(variantPrice['selling_price'].toString()) ?? 0.0;
        }
        
        // Extract attribute values
        final attributeValues = variant['attribute_values'] as List?;
        final attrsList = <Map<String, dynamic>>[];
        if (attributeValues != null) {
          for (final attr in attributeValues) {
            if (attr is Map<String, dynamic>) {
              attrsList.add({
                'attribute_name': attr['attribute_name']?.toString() ?? '',
                'value': attr['value']?.toString() ?? '',
              });
            }
          }
        }
        
        // Get parent product info
        final parentProduct = variant['parent_product'] as Map?;
        
        variantList.add({
          'id': variant['id']?.toString() ?? variant['sku']?.toString() ?? '',
          'sku': variant['sku']?.toString() ?? '',
          'name': variant['name']?.toString() ?? 'Variant',
          'price': price,
          'category': categoryName,
          'barcode': variant['barcode']?.toString(),
          'barcode_type': product['barcode_type']?.toString(),
          'description': variant['description']?.toString() ?? product['description']?.toString(),
          'unit': variant['unit']?.toString() ?? product['unit']?.toString() ?? 'pcs',
          'is_active': variant['is_active'] ?? true,
          'product_category_id': productCategory is Map ? productCategory['id']?.toString() : null,
          'is_variant': true,
          'parent_product_id': product['id']?.toString(),
          'parent_product_name': parentProduct?['name']?.toString() ?? product['name']?.toString(),
          'attribute_values': attrsList,
        });
      }
      
      return variantList;
    }

    // Regular product transformation (no variants)
    // Extract category name from product_category
    final productCategory = product['product_category'];
    final categoryName = (productCategory is Map && productCategory['name'] != null)
        ? productCategory['name'].toString()
        : '';
    
    if (categoryName.isEmpty && product.containsKey('product_category')) {
      print('⚠ Product ${product['name'] ?? product['sku']}: product_category exists but name is empty. Type: ${productCategory.runtimeType}');
    }

    // Extract price from current_price.selling_price
    final currentPrice = product['current_price'];
    double price = 0.0;
    if (currentPrice is Map && currentPrice['selling_price'] != null) {
      price = (currentPrice['selling_price'] is num)
          ? (currentPrice['selling_price'] as num).toDouble()
          : double.tryParse(currentPrice['selling_price'].toString()) ?? 0.0;
    } else if (product.containsKey('current_price')) {
      print('⚠ Product ${product['name'] ?? product['sku']}: current_price exists but selling_price not found. Type: ${currentPrice.runtimeType}, Value: $currentPrice');
    }

    final transformed = {
      'id': product['id']?.toString() ?? product['sku']?.toString() ?? '',
      'sku': product['sku']?.toString() ?? '',
      'name': product['name']?.toString() ?? 'Product',
      'price': price,
      'category': categoryName,
      'barcode': product['barcode']?.toString(),
      'barcode_type': product['barcode_type']?.toString(),
      'description': product['description']?.toString(),
      'unit': product['unit']?.toString(),
      'is_active': product['is_active'] ?? true,
      'product_category_id': product['product_category']?['id']?.toString(),
      'tax_category_id': product['tax_category']?['id']?.toString(),
      'is_variant': false,
    };
    
    return transformed;
  }

  Map<String, dynamic> transformVariant(dynamic variant) {
    if (variant is! Map<String, dynamic>) {
      print('⚠ transformVariant: variant is not a Map, type: ${variant.runtimeType}');
      return {};
    }

    // Extract category from parent_product
    final parentProduct = variant['parent_product'] as Map?;
    final productCategory = parentProduct?['product_category'] as Map?;
    final categoryName = (productCategory != null && productCategory['name'] != null)
        ? productCategory['name'].toString()
        : '';

    // Extract price from variant current_price.selling_price
    final variantPrice = variant['current_price'];
    double price = 0.0;
    if (variantPrice is Map && variantPrice['selling_price'] != null) {
      price = (variantPrice['selling_price'] is num)
          ? (variantPrice['selling_price'] as num).toDouble()
          : double.tryParse(variantPrice['selling_price'].toString()) ?? 0.0;
    }

    // Extract attribute values
    final attributeValues = variant['attribute_values'] as List?;
    final attrsList = <Map<String, dynamic>>[];
    if (attributeValues != null) {
      for (final attr in attributeValues) {
        if (attr is Map<String, dynamic>) {
          attrsList.add({
            'attribute_name': attr['attribute_name']?.toString() ?? '',
            'value': attr['value']?.toString() ?? '',
          });
        }
      }
    }

    final transformed = {
      'id': variant['id']?.toString() ?? variant['sku']?.toString() ?? '',
      'sku': variant['sku']?.toString() ?? '',
      'name': variant['name']?.toString() ?? 'Variant',
      'price': price,
      'category': categoryName,
      'barcode': variant['barcode']?.toString(),
      'description': variant['description']?.toString(),
      'unit': variant['unit']?.toString() ?? 'pcs',
      'is_active': variant['is_active'] ?? true,
      'is_variant': true,
      'parent_product_id': parentProduct?['id']?.toString(),
      'parent_product_name': parentProduct?['name']?.toString(),
      'attribute_values': attrsList,
      'product_category_id': productCategory?['id']?.toString(),
    };

    return transformed;
  }

  @override
  Future<void> seedDemoIfEmpty() async {
    // No-op for backend repository
    await _refreshProducts();
  }

  @override
  Future<void> searchAndCache(String query) async {
    if (query.isEmpty) return;
    try {
      final response = await _apiClient.get('/products/search?q=$query', auth: true);
      final dynamic data = response['data'];
      
      if (data is List) {
        final allResults = <Map<String, dynamic>>[];
        
        for (final product in data) {
          final transformed = transformProduct(product);
          
          if (transformed is List) {
            // Product had variants, add each variant
            allResults.addAll(transformed.cast<Map<String, dynamic>>());
          } else if (transformed is Map<String, dynamic>) {
            // Regular product
            allResults.add(transformed);
          }
        }
        
        // Merge with cached products and emit
        final merged = <String, Map<String, dynamic>>{};
        for (final p in _cachedProducts) {
          merged[p['id']?.toString() ?? ''] = p;
        }
        for (final p in allResults) {
          merged[p['id']?.toString() ?? ''] = p;
        }
        _cachedProducts = merged.values.cast<Map<String, dynamic>>().toList();
        _productsController.add(_cachedProducts);
      }
    } catch (e) {
      // Search failed, keep cached products
    }
  }

  @override
  Future<void> create(Map<String, dynamic> product) async {
    // Create product via API
    await _apiClient.post('/products', body: {
      'sku': product['sku'] ?? product['id'],
      'name': product['name'],
      'description': product['description'] ?? '',
      'unit': product['unit'] ?? 'pcs',
      'product_category_id': product['product_category_id'],
      'tax_category_id': product['tax_category_id'],
      'barcode': product['barcode'],
      'barcode_type': product['barcode_type'] ?? 'EAN13',
      'is_active': product['is_active'] ?? true,
    }, auth: true);
    // Refresh products after creation
    await _refreshProducts();
  }

  void dispose() {
    _refreshTimer?.cancel();
    _productsController.close();
  }
}

class ProductRepositoryLocal implements ProductRepository {
  ProductRepositoryLocal({LocalDb? db}) : _db = db ?? sl<LocalDb>();
  final LocalDb _db;

  @override
  Stream<List<Map<String, dynamic>>> streamAll() => _db.watchProducts();

  @override
  Future<void> searchAndCache(String query) async {
    // Stub: simulate remote search and write to local DB
    if (query.isEmpty) return;
    await _db.upsertProducts([
      {
        'id': 'sku-$query',
        'sku': 'sku-$query',
        'name': 'Demo $query',
        'price': 9.99,
        'category': 'Snacks',
        // Backend-aligned fields
        'barcode': '000${query}000',
        'barcode_type': 'ean13',
        'description': 'Autogenerated demo product for "$query"',
        'unit': 'pcs',
        'tax_category_id': null,
        'product_category_id': _categoryIdMap['Snacks'],
        'is_active': true,
      }
    ]);
  }

  @override
  Future<void> seedDemoIfEmpty() async {
    // Seed a broader set of products across categories to support pagination and filters
    final List<Map<String, dynamic>> seed = [
      // Cakes
      _p('1', '111', 'Raspberry Tart', 6.12, 'Cakes'),
      _p('2', '222', 'Lemon Tart', 2.86, 'Cakes'),
      _p('3', '333', 'Chocolate Cake', 24.86, 'Cakes'),
      _p('4', '334', 'Fruit Tart', 6.12, 'Cakes'),
      _p('5', '335', 'Mini Chocolate Cake', 6.12, 'Cakes'),
      // Pastry
      _p('6', '401', 'Butter Croissant', 1.95, 'Pastry'),
      _p('7', '402', 'Almond Croissant', 2.45, 'Pastry'),
      _p('8', '403', 'Pain au Chocolat', 2.15, 'Pastry'),
      _p('9', '404', 'Cinnamon Roll', 2.35, 'Pastry'),
      _p('10', '405', 'Danish Pastry', 2.55, 'Pastry'),
      // Ice Cream
      _p('11', '501', 'Vanilla Ice Cream', 3.50, 'Ice Cream'),
      _p('12', '502', 'Chocolate Ice Cream', 3.70, 'Ice Cream'),
      _p('13', '503', 'Strawberry Gelato', 3.90, 'Ice Cream'),
      _p('14', '504', 'Mint Choc Chip', 3.80, 'Ice Cream'),
      _p('15', '505', 'Salted Caramel', 3.95, 'Ice Cream'),
      // Pancakes
      _p('16', '601', 'Classic Pancakes', 4.50, 'Pancakes'),
      _p('17', '602', 'Blueberry Pancakes', 4.95, 'Pancakes'),
      _p('18', '603', 'Banana Pancakes', 4.95, 'Pancakes'),
      _p('19', '604', 'Protein Pancakes', 5.50, 'Pancakes'),
      // Vegan
      _p('20', '701', 'Vegan Brownie', 2.95, 'Vegan'),
      _p('21', '702', 'Vegan Muffin', 2.75, 'Vegan'),
      _p('22', '703', 'Vegan Cookie', 1.95, 'Vegan'),
      _p('23', '704', 'Vegan Cheesecake', 3.95, 'Vegan'),
      // Drinks
      _p('24', '801', 'Espresso', 1.80, 'Drinks'),
      _p('25', '802', 'Americano', 2.10, 'Drinks'),
      _p('26', '803', 'Latte', 2.65, 'Drinks'),
      _p('27', '804', 'Cappuccino', 2.65, 'Drinks'),
      _p('28', '805', 'Hot Chocolate', 2.75, 'Drinks'),
      _p('29', '806', 'Iced Latte', 2.85, 'Drinks'),
      // Snacks
      _p('30', '901', 'Granola Bar', 1.20, 'Snacks'),
      _p('31', '902', 'Trail Mix', 1.50, 'Snacks'),
      _p('32', '903', 'Fruit Cup', 1.40, 'Snacks'),
      _p('33', '904', 'Yogurt', 1.30, 'Snacks'),
      // Breakfast
      _p('34', '1001', 'Avocado Toast', 4.10, 'Breakfast'),
      _p('35', '1002', 'Breakfast Burrito', 4.95, 'Breakfast'),
      _p('36', '1003', 'Oatmeal Bowl', 3.50, 'Breakfast'),
      // Lunch
      _p('37', '1101', 'Chicken Sandwich', 5.95, 'Lunch'),
      _p('38', '1102', 'Veggie Wrap', 5.50, 'Lunch'),
      _p('39', '1103', 'Quinoa Salad', 5.75, 'Lunch'),
      // Dinner
      _p('40', '1201', 'Pasta Alfredo', 7.95, 'Dinner'),
      _p('41', '1202', 'Grilled Salmon', 9.95, 'Dinner'),
      _p('42', '1203', 'Veggie Stir Fry', 7.50, 'Dinner'),
    ];
    await _db.upsertProducts(seed);
  }

  @override
  Future<void> create(Map<String, dynamic> product) async {
    await _db.upsertProducts([product]);
  }

  // Helpers to create backend-aligned product maps while keeping UI price & category
  Map<String, dynamic> _p(String id, String sku, String name, double price, String category) {
    return {
      'id': id,
      'sku': sku,
      'name': name,
      'price': price,
      'category': category,
      // Backend-aligned fields
      'barcode': 'BAR$sku',
      'barcode_type': 'ean13',
      'description': name,
      'unit': 'pcs',
      'tax_category_id': null,
      'product_category_id': _categoryIdMap[category],
      'is_active': true,
    };
  }

  static const Map<String, String> _categoryIdMap = {
    'Cakes': '00000000-0000-0000-0000-00000000c001',
    'Pastry': '00000000-0000-0000-0000-00000000c002',
    'Ice Cream': '00000000-0000-0000-0000-00000000c003',
    'Pancakes': '00000000-0000-0000-0000-00000000c004',
    'Vegan': '00000000-0000-0000-0000-00000000c005',
    'Drinks': '00000000-0000-0000-0000-00000000c006',
    'Snacks': '00000000-0000-0000-0000-00000000c007',
    'Breakfast': '00000000-0000-0000-0000-00000000c008',
    'Lunch': '00000000-0000-0000-0000-00000000c009',
    'Dinner': '00000000-0000-0000-0000-00000000c010',
  };
}


