import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../app/di/injector.dart';
import '../../../data/local/local_db.dart';
import '../../../data/sync/sync_manager.dart';

class InventoryTransferState {
  const InventoryTransferState({this.submitting = false, this.error});
  final bool submitting;
  final String? error;
}

class InventoryTransferCubit extends Cubit<InventoryTransferState> {
  InventoryTransferCubit({LocalDb? db, SyncManager? sync})
      : _db = db ?? sl<LocalDb>(),
        _sync = sync ?? sl<SyncManager>(),
        super(const InventoryTransferState());

  final LocalDb _db;
  final SyncManager _sync;

  Future<bool> transfer({required String productId, required String fromBranch, required String toBranch, required int qty}) async {
    emit(const InventoryTransferState(submitting: true));
    try {
      await _db.enqueueOperation('transfer', {
        'product_id': productId,
        'from_branch': fromBranch,
        'to_branch': toBranch,
        'qty': qty,
      });
      await _sync.syncNow();
      emit(const InventoryTransferState(submitting: false));
      return true;
    } catch (e) {
      emit(InventoryTransferState(submitting: false, error: e.toString()));
      return false;
    }
  }
}


