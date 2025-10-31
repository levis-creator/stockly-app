import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';

import '../design_system/theme.dart';
import 'router.dart';
import '../features/auth/cubit/auth_cubit.dart';
import '../features/auth/cubit/feature_gate_cubit.dart';
import '../features/auth/cubit/session_cubit.dart';
import '../features/settings/cubit/theme_cubit.dart';

class StocklyApp extends StatelessWidget {
  const StocklyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiBlocProvider(
      providers: [
        BlocProvider(create: (_) => AuthCubit()),
        BlocProvider(create: (_) => SessionCubit()),
        BlocProvider(create: (_) => FeatureGateCubit()),
        BlocProvider(create: (_) => ThemeCubit()),
      ],
      child: Builder(builder: (context) {
        final GoRouter router = createRouter(context.read<AuthCubit>());
        return BlocBuilder<ThemeCubit, ThemeMode>(
          builder: (context, mode) => MaterialApp.router(
            title: 'Stockly',
            themeMode: mode,
            theme: buildLightTheme(),
            darkTheme: buildDarkTheme(),
            routerConfig: router,
            locale: const Locale('en'),
            supportedLocales: const [Locale('en')],
            debugShowCheckedModeBanner: false,
          ),
        );
      }),
    );
  }
}


