import 'dart:async';
import 'dart:convert';

import 'package:connectivity_plus/connectivity_plus.dart';

import '../local/local_db.dart';
import 'sync_manager.dart';

class SyncManagerImpl implements SyncManager {
  SyncManagerImpl(this._db) {
    _subscriptions.add(Connectivity().onConnectivityChanged.listen((results) async {
      final bool online = !results.contains(ConnectivityResult.none);
      if (online) {
        await syncNow();
      }
    }));
  }

  final LocalDb _db;
  final StreamController<SyncStatus> _status$ = StreamController.broadcast();
  final List<StreamSubscription> _subscriptions = [];

  @override
  Stream<SyncStatus> get status$ => _status$.stream;

  @override
  Future<void> enqueueCheckout(Map<String, dynamic> payload) async {
    await _db.enqueueOperation('checkout', payload);
    _status$.add(SyncStatus.queued);
  }

  @override
  Future<void> syncNow() async {
    _status$.add(SyncStatus.syncing);
    try {
      final ops = await _db.pendingOperations();
      for (final op in ops) {
        // Simulate server call by delaying and then marking done.
        await Future<void>.delayed(const Duration(milliseconds: 50));
        // In a real implementation, call Laravel endpoints based on `op['type']` and `jsonDecode(payload)`.
        await _db.markOperationDone(op['id'] as String);
      }
      _status$.add(SyncStatus.idle);
    } catch (_) {
      _status$.add(SyncStatus.failed);
    }
  }

  void dispose() {
    for (final s in _subscriptions) {
      s.cancel();
    }
    _status$.close();
  }
}


