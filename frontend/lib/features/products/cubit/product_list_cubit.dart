import 'dart:async';

import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../data/repositories/product_repository.dart';

class ProductListState {
  const ProductListState({
    this.allItems = const [],
    this.visibleItems = const [],
    this.categories = const ['All'],
    this.selectedCategory = 'All',
    this.page = 1,
    this.pageSize = 12,
    this.totalItems = 0,
    this.loading = false,
    this.query = '',
  });

  final List<Map<String, dynamic>> allItems; // complete data from repo
  final List<Map<String, dynamic>> visibleItems; // after filters + pagination
  final List<String> categories; // includes "All"
  final String selectedCategory;
  final int page;
  final int pageSize;
  final int totalItems;
  final bool loading;
  final String query;

  ProductListState copyWith({
    List<Map<String, dynamic>>? allItems,
    List<Map<String, dynamic>>? visibleItems,
    List<String>? categories,
    String? selectedCategory,
    int? page,
    int? pageSize,
    int? totalItems,
    bool? loading,
    String? query,
  }) {
    return ProductListState(
      allItems: allItems ?? this.allItems,
      visibleItems: visibleItems ?? this.visibleItems,
      categories: categories ?? this.categories,
      selectedCategory: selectedCategory ?? this.selectedCategory,
      page: page ?? this.page,
      pageSize: pageSize ?? this.pageSize,
      totalItems: totalItems ?? this.totalItems,
      loading: loading ?? this.loading,
      query: query ?? this.query,
    );
  }
}

class ProductListCubit extends Cubit<ProductListState> {
  ProductListCubit(this._repo) : super(const ProductListState());
  final ProductRepository _repo;
  StreamSubscription? _sub;
  bool _seedRequested = false;

  Future<void> init() async {
    _sub?.cancel();
    _sub = _repo.streamAll().listen((e) {
      // For backend repository, no need to seed - products come from API
      final next = _derive(e, state.query, state.selectedCategory, state.page, state.pageSize);
      emit(next);
    });
    // For backend repository, seedDemoIfEmpty just triggers a refresh
    await _repo.seedDemoIfEmpty();
  }

  Future<void> search(String q) async {
    emit(state.copyWith(loading: true, query: q));
    await _repo.searchAndCache(q);
    // stream will update; also locally recompute for immediate responsiveness
    final next = _derive(state.allItems, q, state.selectedCategory, 1, state.pageSize);
    emit(next.copyWith(loading: false));
  }

  void setCategory(String c) {
    final next = _derive(state.allItems, state.query, c, 1, state.pageSize);
    emit(next);
  }

  void setPage(int p) {
    final totalPages = ((state.totalItems + state.pageSize - 1) / state.pageSize).floor();
    final clamped = p < 1 ? 1 : (p > totalPages && totalPages > 0 ? totalPages : p);
    final next = _derive(state.allItems, state.query, state.selectedCategory, clamped, state.pageSize);
    emit(next);
  }

  Future<void> addProduct(Map<String, dynamic> product) async {
    await _repo.create(product);
  }

  ProductListState _derive(
    List<Map<String, dynamic>> source,
    String query,
    String category,
    int page,
    int pageSize,
  ) {
    // categories from data
    final Set<String> cats = {'All'};
    for (final it in source) {
      final cat = (it['category'] ?? '').toString();
      if (cat.isNotEmpty) cats.add(cat);
    }

    // filter by query and category
    final q = query.trim().toLowerCase();
    final filtered = source.where((p) {
      final matchesQuery = q.isEmpty
          ? true
          : (p['name']?.toString().toLowerCase().contains(q) == true || p['sku']?.toString().toLowerCase().contains(q) == true);
      final matchesCat = category == 'All' || p['category']?.toString() == category;
      return matchesQuery && matchesCat;
    }).toList();

    // sort by name asc for deterministic view
    filtered.sort((a, b) => a['name'].toString().compareTo(b['name'].toString()));

    final total = filtered.length;
    final start = (page - 1) * pageSize;
    final end = start + pageSize;
    final visible = start >= total ? <Map<String, dynamic>>[] : filtered.sublist(start, end > total ? total : end);

    return ProductListState(
      allItems: source,
      visibleItems: visible,
      categories: cats.toList(),
      selectedCategory: category,
      page: page,
      pageSize: pageSize,
      totalItems: total,
      loading: false,
      query: query,
    );
  }

  @override
  Future<void> close() {
    _sub?.cancel();
    // Dispose backend repository if it's a ProductRepositoryBackend
    try {
      if (_repo is ProductRepositoryBackend) {
        (_repo as ProductRepositoryBackend).dispose();
      }
    } catch (_) {
      // Ignore errors during dispose
    }
    return super.close();
  }
}


