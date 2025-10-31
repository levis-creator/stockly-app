import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../app/di/injector.dart';
import '../../../data/local/local_db.dart';
import '../../../data/sync/sync_manager.dart';

class InventoryAdjustState {
  const InventoryAdjustState({this.submitting = false, this.error});
  final bool submitting;
  final String? error;
}

class InventoryAdjustCubit extends Cubit<InventoryAdjustState> {
  InventoryAdjustCubit({LocalDb? db, SyncManager? sync})
      : _db = db ?? sl<LocalDb>(),
        _sync = sync ?? sl<SyncManager>(),
        super(const InventoryAdjustState());

  final LocalDb _db;
  final SyncManager _sync;

  Future<bool> adjust({required String productId, required String branchId, required int delta, required String reason}) async {
    emit(const InventoryAdjustState(submitting: true));
    try {
      await _db.enqueueOperation('adjust', {'product_id': productId, 'branch_id': branchId, 'delta': delta, 'reason': reason});
      await _sync.syncNow();
      emit(const InventoryAdjustState(submitting: false));
      return true;
    } catch (e) {
      emit(InventoryAdjustState(submitting: false, error: e.toString()));
      return false;
    }
  }
}


