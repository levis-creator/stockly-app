import 'package:flutter/material.dart';
import 'package:flutter/foundation.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

class ScannerSheet extends StatefulWidget {
  const ScannerSheet({super.key, this.title = 'Scan Barcode'});
  final String title;

  @override
  State<ScannerSheet> createState() => _ScannerSheetState();
}

class _ScannerSheetState extends State<ScannerSheet> {
  final MobileScannerController _controller = MobileScannerController(torchEnabled: false);
  bool _handled = false;

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          ListTile(
            leading: const Icon(Icons.qr_code_scanner),
            title: Text(widget.title),
            trailing: IconButton(onPressed: () => Navigator.of(context).pop(), icon: const Icon(Icons.close)),
          ),
          _ScannerArea(controller: _controller, onValue: (value) {
            _handled = true;
            Navigator.of(context).pop(value);
          }),
          const SizedBox(height: 12),
          Row(mainAxisAlignment: MainAxisAlignment.center, children: [
            IconButton(onPressed: () => _controller.toggleTorch(), icon: const Icon(Icons.flashlight_on)),
            const SizedBox(width: 12),
            IconButton(onPressed: () => _controller.switchCamera(), icon: const Icon(Icons.cameraswitch)),
          ]),
          const SizedBox(height: 12),
        ],
      ),
    );
  }
}


class _ScannerArea extends StatelessWidget {
  const _ScannerArea({required this.controller, required this.onValue});
  final MobileScannerController controller;
  final void Function(String value) onValue;

  bool get _supportedPlatform {
    if (kIsWeb) return true;
    switch (defaultTargetPlatform) {
      case TargetPlatform.android:
      case TargetPlatform.iOS:
        return true;
      default:
        return false;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (!_supportedPlatform) {
      return SizedBox(
        height: 260,
        child: Center(child: Text('Scanner not available on this platform')),
      );
    }
    return SizedBox(
      height: 260,
      child: MobileScanner(
        controller: controller,
        onDetect: (capture) {
          final codes = capture.barcodes;
          if (codes.isNotEmpty) {
            final String? value = codes.first.rawValue;
            if (value != null) onValue(value);
          }
        },
      ),
    );
  }
}

