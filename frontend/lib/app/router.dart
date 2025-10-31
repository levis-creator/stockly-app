import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../features/analytics/view/analytics_screen.dart';
import '../features/inventory/view/inventory_screen.dart';
import '../features/pos/view/pos_screen.dart';
import '../features/pos/view/payment_methods_screen.dart';
import '../features/pos/view/split_payment_screen.dart';
import '../features/pos/view/card_entry_dialog.dart';
import '../features/products/view/products_screen.dart';
import '../features/sales/view/sales_screen.dart';
import '../features/settings/view/settings_screen.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import '../features/sync/sync_cubit.dart';
import '../app/di/injector.dart';
import '../data/sync/sync_manager.dart';
import '../features/pos/cart/cart_cubit.dart';
import '../features/auth/cubit/auth_cubit.dart';
import '../features/auth/view/login_screen.dart';
import 'dart:async';
import '../common/utils/responsive.dart';
import '../features/settings/cubit/theme_cubit.dart';
import 'package:connectivity_plus/connectivity_plus.dart';

class _GoRouterRefreshStream extends ChangeNotifier {
  _GoRouterRefreshStream(Stream<dynamic> stream) {
    _sub = stream.asBroadcastStream().listen((_) => notifyListeners());
  }
  late final StreamSubscription<dynamic> _sub;
  @override
  void dispose() {
    _sub.cancel();
    super.dispose();
  }
}

GoRouter createRouter(AuthCubit auth) {
  return GoRouter(
    initialLocation: '/pos',
    refreshListenable: _GoRouterRefreshStream(auth.stream),
    redirect: (context, state) {
      final bool loggedIn = auth.state is Authenticated;
      final bool atLogin = state.fullPath == '/login';
      if (!loggedIn && !atLogin) return '/login';
      if (loggedIn && atLogin) return '/pos';
      return null;
    },
    routes: [
      GoRoute(path: '/login', builder: (c, s) => const LoginScreen()),
      StatefulShellRoute.indexedStack(
        builder: (context, state, navigationShell) => _ScaffoldShell(shell: navigationShell),
        branches: [
          StatefulShellBranch(routes: [
            GoRoute(path: '/pos', builder: (c, s) => const PosScreen()),
            GoRoute(path: '/pos/methods', builder: (c, s) => const PaymentMethodsScreen()),
            GoRoute(path: '/pos/split', builder: (c, s) => const SplitPaymentScreen()),
            GoRoute(
              path: '/pos/card',
              builder: (c, s) => const _CardRoute(),
            ),
          ]),
          StatefulShellBranch(routes: [GoRoute(path: '/products', builder: (c, s) => const ProductsScreen())]),
          StatefulShellBranch(routes: [GoRoute(path: '/inventory', builder: (c, s) => const InventoryScreen())]),
          StatefulShellBranch(routes: [GoRoute(path: '/sales', builder: (c, s) => const SalesScreen())]),
          StatefulShellBranch(routes: [GoRoute(path: '/analytics', builder: (c, s) => const AnalyticsScreen())]),
          StatefulShellBranch(routes: [GoRoute(path: '/settings', builder: (c, s) => const SettingsScreen())]),
        ],
      ),
    ],
  );
}

class _ScaffoldShell extends StatelessWidget {
  const _ScaffoldShell({required this.shell});
  final StatefulNavigationShell shell;

  void _onTap(int index) {
    shell.goBranch(index, initialLocation: index == shell.currentIndex);
  }

  @override
  Widget build(BuildContext context) {
    return MultiBlocProvider(
      providers: [
        BlocProvider(create: (_) => SyncCubit()),
        BlocProvider(create: (_) => CartCubit()),
      ],
      child: Builder(builder: (context) {
        return LayoutBuilder(builder: (context, constraints) {
          final bool large = !isPhoneWidth(constraints.maxWidth);
          return Scaffold(
          body: SafeArea(
            child: Column(
              children: [
                BlocBuilder<SyncCubit, SyncState>(
                  builder: (context, state) {
                    if (state.isQueued) {
                      return MaterialBanner(
                        content: const Text('Operations queued. Will sync when online.'),
                        leading: const Icon(Icons.cloud_off_outlined),
                        actions: [
                          TextButton(onPressed: () => sl<SyncManager>().syncNow(), child: const Text('Sync Now')),
                          TextButton(onPressed: () {}, child: const Text('Dismiss')),
                        ],
                      );
                    }
                    return const SizedBox.shrink();
                  },
                ),
                if (large)
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 8),
                    child: SizedBox(
                      height: 48,
                      child: Row(
                        children: [
                          const Spacer(),
                          IconButton(
                            tooltip: 'Toggle theme',
                            onPressed: () => context.read<ThemeCubit>().toggle(),
                            icon: Icon(
                              Theme.of(context).brightness == Brightness.dark
                                  ? Icons.dark_mode
                                  : Icons.light_mode,
                            ),
                          ),
                          const SizedBox(width: 4),
                          BlocBuilder<AuthCubit, AuthState>(
                            builder: (context, state) {
                              String label = 'U';
                              if (state is Authenticated) {
                                final n = state.name.trim();
                                label = n.isNotEmpty ? n.characters.first.toUpperCase() : 'U';
                              }
                              return PopupMenuButton<String>(
                                tooltip: 'Account',
                                elevation: 6,
                                position: PopupMenuPosition.under,
                                offset: const Offset(-12, 6),
                                constraints: const BoxConstraints(minWidth: 280),
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                                onSelected: (value) async {
                                  switch (value) {
                                    case 'profile':
                                      showDialog(
                                        context: context,
                                        builder: (_) => const AlertDialog(
                                          title: Text('Profile'),
                                          content: Text('Profile coming soon'),
                                        ),
                                      );
                                      break;
                                    case 'settings':
                                      context.go('/settings');
                                      break;
                                    case 'logout':
                                      context.read<AuthCubit>().logout();
                                      context.go('/login');
                                      break;
                                  }
                                },
                                itemBuilder: (c) {
                                  final theme = Theme.of(c);
                                  String userName = 'User';
                                  final st = context.read<AuthCubit>().state;
                                  if (st is Authenticated) {
                                    userName = st.name.isNotEmpty ? st.name : 'User';
                                  }
                                  return [
                                    PopupMenuItem<String>(
                                      enabled: false,
                                      child: Row(
                                        children: [
                                          CircleAvatar(radius: 14, child: Text(label)),
                                          const SizedBox(width: 8),
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment: CrossAxisAlignment.start,
                                              mainAxisSize: MainAxisSize.min,
                                              children: [
                                                Text(userName, style: theme.textTheme.bodyMedium?.copyWith(fontWeight: FontWeight.w600)),
                                                Text('Signed in', style: theme.textTheme.bodySmall?.copyWith(color: theme.colorScheme.outline)),
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                    const PopupMenuDivider(),
                                    PopupMenuItem<String>(
                                      value: 'profile',
                                      child: ListTile(
                                        contentPadding: EdgeInsets.zero,
                                        leading: const Icon(Icons.person_outline),
                                        title: const Text('Profile'),
                                      ),
                                    ),
                                    PopupMenuItem<String>(
                                      value: 'settings',
                                      child: ListTile(
                                        contentPadding: EdgeInsets.zero,
                                        leading: const Icon(Icons.settings_outlined),
                                        title: const Text('Settings'),
                                      ),
                                    ),
                                    const PopupMenuDivider(),
                                    PopupMenuItem<String>(
                                      value: 'logout',
                                      child: ListTile(
                                        contentPadding: EdgeInsets.zero,
                                        leading: const Icon(Icons.logout),
                                        title: const Text('Logout'),
                                      ),
                                    ),
                                  ];
                                },
                                child: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    CircleAvatar(
                                      radius: 16,
                                      child: Text(label),
                                    ),
                                    const SizedBox(width: 6),
                                    const Icon(Icons.expand_more, size: 18),
                                  ],
                                ),
                              );
                            },
                          ),
                        ],
                      ),
                    ),
                  ),
                Expanded(child: shell),
              ],
            ),
          ),
          bottomNavigationBar: _BottomBarWithConnectivity(
            currentIndex: shell.currentIndex,
            onTap: _onTap,
          ),
          );
        });
      }),
    );
  }
}

class _CardRoute extends StatelessWidget {
  const _CardRoute();
  @override
  Widget build(BuildContext context) {
    WidgetsBinding.instance.addPostFrameCallback((_) async {
      final result = await showDialog<bool>(context: context, builder: (_) => const CardEntryDialog());
      if (context.mounted) context.pop(result);
    });
    return const Scaffold(body: SizedBox.shrink());
  }
}

class _BottomBarWithConnectivity extends StatelessWidget {
  const _BottomBarWithConnectivity({
    required this.currentIndex,
    required this.onTap,
  });
  final int currentIndex;
  final void Function(int) onTap;

  @override
  Widget build(BuildContext context) {
    final ColorScheme scheme = Theme.of(context).colorScheme;
    // Offline boolean stream with initial value and subsequent changes
    final Stream<bool> stream = _BottomBarWithConnectivity._offlineStream();
    return StreamBuilder<bool>(
      stream: stream,
      builder: (context, snapshot) {
        final bool offline = snapshot.data ?? false;
        return Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            if (offline)
              Container(
                width: double.infinity,
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                decoration: BoxDecoration(color: scheme.errorContainer, border: Border(top: BorderSide(color: scheme.error))),
                child: Row(
                  children: [
                    Icon(Icons.wifi_off, size: 18, color: scheme.onErrorContainer),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        "You're offline. Some actions will sync when back online.",
                        style: TextStyle(color: scheme.onErrorContainer, fontWeight: FontWeight.w600),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ],
                ),
              ),
            NavigationBar(
              selectedIndex: currentIndex,
              onDestinationSelected: onTap,
              destinations: const [
                NavigationDestination(icon: Icon(Icons.point_of_sale_outlined), selectedIcon: Icon(Icons.point_of_sale), label: 'POS'),
                NavigationDestination(icon: Icon(Icons.inventory_2_outlined), selectedIcon: Icon(Icons.inventory_2), label: 'Products'),
                NavigationDestination(icon: Icon(Icons.warehouse_outlined), selectedIcon: Icon(Icons.warehouse), label: 'Inventory'),
                NavigationDestination(icon: Icon(Icons.receipt_long_outlined), selectedIcon: Icon(Icons.receipt_long), label: 'Sales'),
                NavigationDestination(icon: Icon(Icons.show_chart_outlined), selectedIcon: Icon(Icons.show_chart), label: 'Analytics'),
                NavigationDestination(icon: Icon(Icons.settings_outlined), selectedIcon: Icon(Icons.settings), label: 'Settings'),
              ],
            ),
          ],
        );
      },
    );
  }

  // Emits true when offline, false otherwise; compatible across plugin versions
  static Stream<bool> _offlineStream() {
    final controller = StreamController<bool>();
    bool castIsOffline(dynamic value) {
      if (value is List<ConnectivityResult>) {
        return value.every((r) => r == ConnectivityResult.none);
      }
      if (value is ConnectivityResult) {
        return value == ConnectivityResult.none;
      }
      return false;
    }

    Connectivity().checkConnectivity()
      .then((initial) {
        try { controller.add(castIsOffline(initial)); } catch (_) {}
      })
      .catchError((_) {});

    final sub = Connectivity().onConnectivityChanged.listen((event) {
      try { controller.add(castIsOffline(event)); } catch (_) {}
    });
    controller.onCancel = () { sub.cancel(); };
    return controller.stream;
  }
}


