import 'package:flutter/material.dart';
import 'package:fl_chart/fl_chart.dart';

class AnalyticsScreen extends StatelessWidget {
  const AnalyticsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Analytics')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Wrap(spacing: 12, runSpacing: 12, children: const [
            _Kpi(title: 'Revenue', value: '£1,245'),
            _Kpi(title: 'Profit', value: '£420'),
            _Kpi(title: 'Avg Sale', value: '£9.48'),
            _Kpi(title: 'Sales Count', value: '132'),
          ]),
          const SizedBox(height: 16),
          Card(
            child: Padding(
              padding: const EdgeInsets.all(12),
              child: SizedBox(
                height: 220,
                child: LineChart(LineChartData(
                  titlesData: FlTitlesData(show: false),
                  gridData: const FlGridData(show: false),
                  borderData: FlBorderData(show: false),
                  lineBarsData: [
                    LineChartBarData(
                      isCurved: true,
                      color: Theme.of(context).colorScheme.primary,
                      barWidth: 3,
                      spots: const [
                        FlSpot(0, 2),
                        FlSpot(1, 2.5),
                        FlSpot(2, 3),
                        FlSpot(3, 2.8),
                        FlSpot(4, 3.6),
                        FlSpot(5, 4.2),
                        FlSpot(6, 3.9),
                      ],
                    )
                  ],
                )),
              ),
            ),
          ),
          const SizedBox(height: 16),
          FilledButton.icon(onPressed: null, icon: const Icon(Icons.file_download_outlined), label: const Text('Export CSV (soon)')),
        ],
      ),
    );
  }
}

class _Kpi extends StatelessWidget {
  const _Kpi({required this.title, required this.value});
  final String title;
  final String value;
  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: 160,
      child: Card(
        child: Padding(
          padding: const EdgeInsets.all(12),
          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Text(title),
            const SizedBox(height: 8),
            Text(value, style: Theme.of(context).textTheme.titleLarge),
          ]),
        ),
      ),
    );
  }
}


