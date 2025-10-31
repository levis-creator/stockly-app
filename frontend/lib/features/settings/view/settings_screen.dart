import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import '../../auth/cubit/feature_gate_cubit.dart';
import '../../auth/cubit/session_cubit.dart';

class SettingsScreen extends StatelessWidget {
  const SettingsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final featureCubit = context.read<FeatureGateCubit>();
    final sessionCubit = context.read<SessionCubit>();
    return Scaffold(
      appBar: AppBar(title: const Text('Settings')),
      body: ListView(
        children: [
          const ListTile(title: Text('Profile'), subtitle: Text('Avatar, name, language, timezone')),
          const Divider(height: 1),
          ListTile(
            title: const Text('Branch'),
            subtitle: Text(sessionCubit.state.branchId ?? 'default'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () async {
              final id = await showDialog<String>(
                context: context,
                builder: (dialogContext) => AlertDialog(
                  title: const Text('Switch Branch'),
                  content: TextField(
                    decoration: const InputDecoration(labelText: 'Branch ID'),
                    onSubmitted: (v) => Navigator.pop(dialogContext, v),
                  ),
                  actions: [
                    TextButton(onPressed: () => Navigator.pop(dialogContext, 'default'), child: const Text('Set')),
                  ],
                ),
              );
              if (id != null) sessionCubit.setBranch(id);
            },
          ),
          const Divider(height: 1),
          SwitchListTile(
            title: const Text('Feature: POS'),
            subtitle: const Text('Toggle visibility for demo'),
            value: featureCubit.state.hasFeature('pos'),
            onChanged: (v) {
              final f = Map<String, bool>.from(featureCubit.state.features);
              f['pos'] = v;
              featureCubit.setFeatures(f);
            },
          ),
          const Divider(height: 1),
          ListTile(
            title: const Text('Logout'),
            leading: const Icon(Icons.logout),
            onTap: () => ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Logged out (mock)'))),
          )
        ],
      ),
    );
  }
}


