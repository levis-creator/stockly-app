import 'dart:async';

import 'package:flutter_bloc/flutter_bloc.dart';

import '../../app/di/injector.dart';
import '../../data/sync/sync_manager.dart';

class SyncState {
  const SyncState(this.status);
  final SyncStatus status;
  bool get isQueued => status == SyncStatus.queued;
}

class SyncCubit extends Cubit<SyncState> {
  SyncCubit({SyncManager? manager})
      : _manager = manager ?? sl<SyncManager>(),
        super(const SyncState(SyncStatus.idle)) {
    _sub = _manager.status$.listen((s) => emit(SyncState(s)));
  }

  final SyncManager _manager;
  StreamSubscription? _sub;

  @override
  Future<void> close() {
    _sub?.cancel();
    return super.close();
  }
}


