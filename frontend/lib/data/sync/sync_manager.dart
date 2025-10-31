import 'dart:async';

import 'package:connectivity_plus/connectivity_plus.dart';

enum SyncStatus { idle, syncing, queued, failed }

abstract class SyncManager {
  Stream<SyncStatus> get status$;
  Future<void> enqueueCheckout(Map<String, dynamic> payload);
  Future<void> syncNow();
}

class SyncManagerStub implements SyncManager {
  final StreamController<SyncStatus> _controller = StreamController.broadcast();
  @override
  Stream<SyncStatus> get status$ => _controller.stream;

  SyncManagerStub() {
    Connectivity().onConnectivityChanged.listen((event) async {
      final bool online = !event.contains(ConnectivityResult.none);
      if (online) {
        await syncNow();
      }
    });
  }

  @override
  Future<void> enqueueCheckout(Map<String, dynamic> payload) async {
    _controller.add(SyncStatus.queued);
  }

  @override
  Future<void> syncNow() async {
    _controller.add(SyncStatus.syncing);
    await Future<void>.delayed(const Duration(milliseconds: 100));
    _controller.add(SyncStatus.idle);
  }
}


