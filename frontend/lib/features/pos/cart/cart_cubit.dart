import 'package:flutter_bloc/flutter_bloc.dart';

enum PriceTier { standard, tier2 }

class CartItem {
  CartItem({required this.id, required this.name, required this.price, this.qty = 1, this.tier = PriceTier.standard, this.lineDiscount = 0.0});
  final String id;
  final String name;
  final double price;
  final int qty;
  final PriceTier tier;
  final double lineDiscount; // amount per line

  CartItem copyWith({int? qty, PriceTier? tier, double? lineDiscount}) =>
      CartItem(id: id, name: name, price: price, qty: qty ?? this.qty, tier: tier ?? this.tier, lineDiscount: lineDiscount ?? this.lineDiscount);

  double get unitPrice => tier == PriceTier.standard ? price : (price * 0.9); // tier2 = 10% off unit price
  double get lineTotal => (unitPrice * qty) - lineDiscount;
}

class CartState {
  const CartState({this.items = const [], this.discount = 0.0, this.taxRate = 0.2, this.validationError});
  final List<CartItem> items;
  final double discount; // global flat amount for now
  final double taxRate; // 20% default
  final String? validationError;

  double get subtotal => items.fold(0.0, (s, i) => s + i.lineTotal);
  double get tax => (subtotal - discount) * taxRate;
  double get total => subtotal - discount + tax;
}

class CartCubit extends Cubit<CartState> {
  CartCubit() : super(const CartState());

  void add(CartItem item) {
    final List<CartItem> list = List<CartItem>.from(state.items);
    final int i = list.indexWhere((e) => e.id == item.id);
    if (i >= 0) {
      list[i] = list[i].copyWith(qty: list[i].qty + 1);
    } else {
      list.add(item);
    }
    emit(CartState(items: list, discount: state.discount, taxRate: state.taxRate));
  }

  void dec(String id) {
    final List<CartItem> list = List<CartItem>.from(state.items);
    final int i = list.indexWhere((e) => e.id == id);
    if (i >= 0) {
      final int q = list[i].qty - 1;
      if (q <= 0) {
        list.removeAt(i);
      } else {
        list[i] = list[i].copyWith(qty: q);
      }
      emit(CartState(items: list, discount: state.discount, taxRate: state.taxRate));
    }
  }

  bool setDiscount(double value) {
    // Global discount cap at 30% of subtotal
    final double cap = state.items.fold(0.0, (s, i) => s + (i.unitPrice * i.qty)) * 0.3;
    if (value > cap) {
      emit(CartState(items: state.items, discount: state.discount, taxRate: state.taxRate, validationError: 'Global discount exceeds 30% cap (£${cap.toStringAsFixed(2)})'));
      return false;
    }
    emit(CartState(items: state.items, discount: value, taxRate: state.taxRate));
    return true;
  }

  void clear() => emit(const CartState());

  bool setTier(String id, PriceTier tier) {
    final List<CartItem> list = List<CartItem>.from(state.items);
    final int i = list.indexWhere((e) => e.id == id);
    if (i >= 0) {
      list[i] = list[i].copyWith(tier: tier);
      emit(CartState(items: list, discount: state.discount, taxRate: state.taxRate));
      return true;
    }
    return false;
  }

  bool setLineDiscount(String id, double amount) {
    final List<CartItem> list = List<CartItem>.from(state.items);
    final int i = list.indexWhere((e) => e.id == id);
    if (i >= 0) {
      // Line discount cap 50% of line base
      final double base = list[i].unitPrice * list[i].qty * 0.5;
      if (amount > base) {
        emit(CartState(items: state.items, discount: state.discount, taxRate: state.taxRate, validationError: 'Line discount exceeds 50% cap (£${base.toStringAsFixed(2)})'));
        return false;
      }
      list[i] = list[i].copyWith(lineDiscount: amount);
      emit(CartState(items: list, discount: state.discount, taxRate: state.taxRate));
      return true;
    }
    return false;
  }
}


