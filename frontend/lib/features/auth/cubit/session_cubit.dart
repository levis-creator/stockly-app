import 'package:flutter_bloc/flutter_bloc.dart';

class SessionState {
  const SessionState({this.tenantId, this.branchId});
  final String? tenantId;
  final String? branchId;

  SessionState copyWith({String? tenantId, String? branchId}) =>
      SessionState(tenantId: tenantId ?? this.tenantId, branchId: branchId ?? this.branchId);
}

class SessionCubit extends Cubit<SessionState> {
  SessionCubit() : super(const SessionState());

  void setTenant(String id) => emit(state.copyWith(tenantId: id));
  void setBranch(String id) => emit(state.copyWith(branchId: id));
}


