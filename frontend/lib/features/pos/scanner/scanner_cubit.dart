import 'package:flutter_bloc/flutter_bloc.dart';

sealed class ScannerState {}

final class ScannerIdle extends ScannerState {}
final class ScannerActive extends ScannerState {}
final class ScannerDenied extends ScannerState {}

class ScannerCubit extends Cubit<ScannerState> {
  ScannerCubit() : super(ScannerIdle());

  void activateCamera() => emit(ScannerActive());
  void deactivate() => emit(ScannerIdle());
  void permissionDenied() => emit(ScannerDenied());

  // For BT wedge scanners, text fields can forward barcode text here.
  void onWedgeInput(String code) {
    // In POS feature we will listen to this via callbacks.
  }
}


