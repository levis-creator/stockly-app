import 'package:flutter/material.dart';

class PaymentOverlay extends StatelessWidget {
  const PaymentOverlay({super.key, required this.visible});
  final bool visible;

  @override
  Widget build(BuildContext context) {
    if (!visible) return const SizedBox.shrink();
    return ColoredBox(
      color: Colors.black.withOpacity(0.35),
      child: Center(
        child: Column(mainAxisSize: MainAxisSize.min, children: const [
          SizedBox(width: 64, height: 64, child: CircularProgressIndicator(strokeWidth: 6)),
          SizedBox(height: 16),
          Text('Payment in Progress....', style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w600)),
        ]),
      ),
    );
  }
}


