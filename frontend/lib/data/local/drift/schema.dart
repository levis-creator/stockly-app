import 'dart:io';

import 'package:drift/drift.dart';
import 'package:drift/native.dart';
import 'package:path/path.dart' as p;
import 'package:path_provider/path_provider.dart';

part 'schema.g.dart';

class ProductsTable extends Table {
  TextColumn get id => text()();
  TextColumn get sku => text().withLength(min: 1, max: 64)();
  TextColumn get name => text()();
  RealColumn get price => real().withDefault(const Constant(0.0))();
  DateTimeColumn get updatedAt => dateTime().nullable()();
  @override
  Set<Column> get primaryKey => {id};
}

class StocksTable extends Table {
  TextColumn get productId => text()();
  TextColumn get branchId => text()();
  IntColumn get onHand => integer().withDefault(const Constant(0))();
  IntColumn get reorderLevel => integer().withDefault(const Constant(5))();
  @override
  Set<Column> get primaryKey => {productId, branchId};
}

class QueuedOpsTable extends Table {
  TextColumn get id => text()();
  TextColumn get type => text()();
  TextColumn get payload => text()();
  TextColumn get status => text().withDefault(const Constant('pending'))();
  DateTimeColumn get createdAt => dateTime().clientDefault(() => DateTime.now())();
  @override
  Set<Column> get primaryKey => {id};
}

@DriftDatabase(tables: [ProductsTable, StocksTable, QueuedOpsTable])
class AppDatabase extends _$AppDatabase {
  AppDatabase() : super(_open());

  @override
  int get schemaVersion => 1;
}

LazyDatabase _open() {
  return LazyDatabase(() async {
    final Directory dir = await getApplicationDocumentsDirectory();
    final File file = File(p.join(dir.path, 'stockly.db'));
    return NativeDatabase.createInBackground(file);
  });
}


