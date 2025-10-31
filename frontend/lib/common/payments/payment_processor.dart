import 'dart:math';

enum PaymentMethod { cash, card }

class PaymentResult {
  PaymentResult(this.success, {this.message});
  final bool success;
  final String? message;
}

abstract class PaymentProcessor {
  Future<PaymentResult> charge({required PaymentMethod method, required double amount});
}

class MockPaymentProcessor implements PaymentProcessor {
  MockPaymentProcessor({this.minDelay = const Duration(milliseconds: 800), this.maxDelay = const Duration(milliseconds: 1500)});
  final Duration minDelay;
  final Duration maxDelay;
  final Random _rng = Random();

  @override
  Future<PaymentResult> charge({required PaymentMethod method, required double amount}) async {
    final int jitter = minDelay.inMilliseconds + _rng.nextInt(maxDelay.inMilliseconds - minDelay.inMilliseconds + 1);
    await Future<void>.delayed(Duration(milliseconds: jitter));
    // 90% success rate
    final bool ok = _rng.nextDouble() < 0.9;
    return PaymentResult(ok, message: ok ? 'Approved' : 'Declined');
  }
}

final PaymentProcessor paymentProcessor = MockPaymentProcessor();


