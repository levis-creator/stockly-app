import 'package:flutter_bloc/flutter_bloc.dart';

sealed class AuthState {}

final class AuthUnknown extends AuthState {}

final class Authenticated extends AuthState {
  Authenticated({required this.userId, required this.name});
  final String userId;
  final String name;
}

final class Unauthenticated extends AuthState {}

class AuthCubit extends Cubit<AuthState> {
  AuthCubit() : super(AuthUnknown());

  void setAuthenticated(String userId, String name) {
    emit(Authenticated(userId: userId, name: name));
  }

  void logout() {
    emit(Unauthenticated());
  }
}


