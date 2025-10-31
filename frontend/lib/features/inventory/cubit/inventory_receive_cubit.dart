import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../app/di/injector.dart';
import '../../../data/local/local_db.dart';
import '../../../data/sync/sync_manager.dart';

class InventoryReceiveState {
  const InventoryReceiveState({this.submitting = false, this.error});
  final bool submitting;
  final String? error;
}

class InventoryReceiveCubit extends Cubit<InventoryReceiveState> {
  InventoryReceiveCubit({LocalDb? db, SyncManager? sync})
      : _db = db ?? sl<LocalDb>(),
        _sync = sync ?? sl<SyncManager>(),
        super(const InventoryReceiveState());

  final LocalDb _db;
  final SyncManager _sync;

  Future<bool> receive({required String productId, required String branchId, required int qty}) async {
    emit(const InventoryReceiveState(submitting: true));
    try {
      await _db.upsertStocks([
        {'product_id': productId, 'branch_id': branchId, 'on_hand': qty}
      ]);
      await _db.enqueueOperation('receive', {'product_id': productId, 'branch_id': branchId, 'qty': qty});
      await _sync.syncNow();
      emit(const InventoryReceiveState(submitting: false));
      return true;
    } catch (e) {
      emit(InventoryReceiveState(submitting: false, error: e.toString()));
      return false;
    }
  }
}


