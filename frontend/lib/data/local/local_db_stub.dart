import 'dart:async';
import 'dart:math';

import 'local_db.dart';

class LocalDbStub implements LocalDb {
  final StreamController<List<Map<String, dynamic>>> _products$ = StreamController.broadcast();
  final StreamController<List<Map<String, dynamic>>> _stocks$ = StreamController.broadcast();

  final List<Map<String, dynamic>> _products = [];
  final List<Map<String, dynamic>> _stocks = [];
  final List<Map<String, dynamic>> _ops = [];

  @override
  Future<void> init() async {
    _products$.add(_products);
    _stocks$.add(_stocks);
  }

  @override
  Stream<List<Map<String, dynamic>>> watchProducts() => _products$.stream;

  @override
  Stream<List<Map<String, dynamic>>> watchStocks() => _stocks$.stream;

  @override
  Future<void> upsertProducts(List<Map<String, dynamic>> products) async {
    for (final p in products) {
      final int i = _products.indexWhere((e) => e['id'] == p['id']);
      if (i >= 0) {
        _products[i] = p;
      } else {
        _products.add(p);
      }
    }
    _products$.add(List.unmodifiable(_products));
  }

  @override
  Future<void> upsertStocks(List<Map<String, dynamic>> stocks) async {
    for (final s in stocks) {
      final int i = _stocks.indexWhere((e) => e['product_id'] == s['product_id'] && e['branch_id'] == s['branch_id']);
      if (i >= 0) {
        _stocks[i] = s;
      } else {
        _stocks.add(s);
      }
    }
    _stocks$.add(List.unmodifiable(_stocks));
  }

  @override
  Future<void> enqueueOperation(String type, Map<String, dynamic> payload) async {
    _ops.add({'id': _randId(), 'type': type, 'payload': payload});
  }

  @override
  Future<List<Map<String, dynamic>>> pendingOperations() async => List.unmodifiable(_ops);

  @override
  Future<void> markOperationDone(String id) async {
    _ops.removeWhere((e) => e['id'] == id);
  }

  String _randId() => Random().nextInt(1 << 31).toString();
}


