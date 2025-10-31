import 'package:flutter_bloc/flutter_bloc.dart';

class FeatureGateState {
  const FeatureGateState({this.features = const {}, this.roles = const {}});
  final Map<String, bool> features; // e.g., {'pos': true}
  final Set<String> roles; // e.g., {'cashier','manager'}

  bool hasFeature(String key) => features[key] ?? false;
  bool hasRole(String role) => roles.contains(role);
}

class FeatureGateCubit extends Cubit<FeatureGateState> {
  FeatureGateCubit() : super(const FeatureGateState());

  void setFeatures(Map<String, bool> f) => emit(FeatureGateState(features: f, roles: state.roles));
  void setRoles(Set<String> r) => emit(FeatureGateState(features: state.features, roles: r));
}


