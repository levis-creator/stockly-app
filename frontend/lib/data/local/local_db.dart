abstract class LocalDb {
  Future<void> init();

  // Products
  Future<void> upsertProducts(List<Map<String, dynamic>> products);
  Stream<List<Map<String, dynamic>>> watchProducts();

  // Stocks
  Future<void> upsertStocks(List<Map<String, dynamic>> stocks);
  Stream<List<Map<String, dynamic>>> watchStocks();

  // Sales queue (for offline)
  Future<void> enqueueOperation(String type, Map<String, dynamic> payload);
  Future<List<Map<String, dynamic>>> pendingOperations();
  Future<void> markOperationDone(String id);
}


