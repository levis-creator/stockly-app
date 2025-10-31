import 'package:flutter_bloc/flutter_bloc.dart';

import '../../../app/di/injector.dart';
import '../../../data/local/local_db.dart';
import '../../../data/sync/sync_manager.dart';

class StocktakeState {
  const StocktakeState({this.submitting = false, this.error});
  final bool submitting;
  final String? error;
}

class StocktakeCubit extends Cubit<StocktakeState> {
  StocktakeCubit({LocalDb? db, SyncManager? sync})
      : _db = db ?? sl<LocalDb>(),
        _sync = sync ?? sl<SyncManager>(),
        super(const StocktakeState());

  final LocalDb _db;
  final SyncManager _sync;

  Future<bool> applyCounts(List<Map<String, dynamic>> counts) async {
    emit(const StocktakeState(submitting: true));
    try {
      await _db.enqueueOperation('stocktake_apply', {'counts': counts});
      await _sync.syncNow();
      emit(const StocktakeState(submitting: false));
      return true;
    } catch (e) {
      emit(StocktakeState(submitting: false, error: e.toString()));
      return false;
    }
  }
}


