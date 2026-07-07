import '../core/api_constants.dart';
import '../models/produk.dart';
import 'api_client.dart';

class ProdukService {
  final _dio = ApiClient().dio;

  Future<List<Produk>> getProduks() async {
    final response = await _dio.get(ApiConstants.produk);
    final List data = response.data;
    return data.map((json) => Produk.fromJson(json)).toList();
  }
}
