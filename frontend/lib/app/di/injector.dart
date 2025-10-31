import 'package:get_it/get_it.dart';
import '../../data/local/local_db.dart';
import '../../data/local/local_db_stub.dart';
import '../../data/sync/sync_manager.dart';
import '../../data/sync/sync_manager_impl.dart';

final GetIt sl = GetIt.instance;

Future<void> setupDI() async {
  // Register services and repositories here as they are implemented.
  sl.registerLazySingleton<LocalDb>(() => LocalDbStub());
  sl.registerLazySingleton<SyncManager>(() => SyncManagerImpl(sl<LocalDb>()));
  await sl<LocalDb>().init();
}


