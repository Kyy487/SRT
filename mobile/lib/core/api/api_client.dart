import 'dart:typed_data';

import 'package:dio/dio.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import '../config.dart';

class ApiException implements Exception {
  final String message;
  final int? status;
  final Map<String, List<String>> errors;
  ApiException(this.message, {this.status, this.errors = const {}});

  bool get isUnauthorized => status == 401;
  bool get isNotVerified => status == 403;

  @override
  String toString() => message;
}

/// Pembungkus Dio: token Bearer, JSON, dan pemetaan error Laravel (422 / 401 / 403).
class ApiClient {
  ApiClient({FlutterSecureStorage? storage})
      : _storage = storage ?? const FlutterSecureStorage(),
        dio = Dio(BaseOptions(
          baseUrl: Config.baseUrl,
          connectTimeout: const Duration(seconds: 15),
          receiveTimeout: const Duration(seconds: 30),
          headers: {'Accept': 'application/json'},
        )) {
    dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) {
        final t = _token;
        if (t != null) options.headers['Authorization'] = 'Bearer $t';
        handler.next(options);
      },
      onError: (e, handler) {
        if (e.response?.statusCode == 401 && _token != null) {
          onUnauthorized?.call();
        }
        handler.next(e);
      },
    ));
  }

  static const _tokenKey = 'srt_token';
  final FlutterSecureStorage _storage;
  final Dio dio;
  String? _token;

  /// Dipanggil saat server menolak token (kedaluwarsa / dicabut).
  void Function()? onUnauthorized;

  String? get token => _token;

  Future<void> loadToken() async {
    _token = await _storage.read(key: _tokenKey);
  }

  Future<void> saveToken(String token) async {
    _token = token;
    await _storage.write(key: _tokenKey, value: token);
  }

  Future<void> clearToken() async {
    _token = null;
    await _storage.delete(key: _tokenKey);
  }

  Future<Map<String, dynamic>> get(String path, {Map<String, dynamic>? query}) =>
      _run(() => dio.get<dynamic>(path, queryParameters: query));

  Future<Map<String, dynamic>> post(String path, {Map<String, dynamic>? data}) =>
      _run(() => dio.post<dynamic>(path, data: data));

  /// POST multipart. [files] = {namaField: pathLokal}.
  Future<Map<String, dynamic>> postMultipart(
    String path, {
    Map<String, dynamic> fields = const {},
    Map<String, String> files = const {},
  }) async {
    final form = FormData();
    fields.forEach((k, v) {
      if (v != null) form.fields.add(MapEntry(k, v.toString()));
    });
    for (final e in files.entries) {
      form.files.add(MapEntry(
        e.key,
        await MultipartFile.fromFile(e.value, filename: e.value.split(RegExp(r'[\\/]')).last),
      ));
    }
    return _run(() => dio.post<dynamic>(path, data: form));
  }

  Future<Uint8List> bytes(String path) async {
    try {
      final r = await dio.get<List<int>>(path, options: Options(responseType: ResponseType.bytes));
      return Uint8List.fromList(r.data ?? const []);
    } on DioException catch (e) {
      throw _map(e);
    }
  }

  Future<void> download(String path, String savePath) async {
    try {
      await dio.download(path, savePath);
    } on DioException catch (e) {
      throw _map(e);
    }
  }

  Future<Map<String, dynamic>> _run(Future<Response<dynamic>> Function() call) async {
    try {
      final r = await call();
      final d = r.data;
      if (d is Map) return Map<String, dynamic>.from(d);
      return <String, dynamic>{};
    } on DioException catch (e) {
      throw _map(e);
    }
  }

  ApiException _map(DioException e) {
    final status = e.response?.statusCode;
    final data = e.response?.data;
    if (data is Map) {
      final errs = <String, List<String>>{};
      if (data['errors'] is Map) {
        (data['errors'] as Map).forEach((k, v) {
          errs['$k'] = v is List ? v.map((x) => '$x').toList() : ['$v'];
        });
      }
      final msg = errs.isNotEmpty
          ? errs.values.first.first
          : (data['message']?.toString() ?? 'Terjadi kesalahan ($status).');
      return ApiException(msg, status: status, errors: errs);
    }
    switch (e.type) {
      case DioExceptionType.connectionTimeout:
      case DioExceptionType.receiveTimeout:
      case DioExceptionType.sendTimeout:
        return ApiException('Koneksi lambat. Coba lagi.');
      case DioExceptionType.connectionError:
        return ApiException('Tidak dapat terhubung ke server. Periksa koneksi internet.');
      default:
        return ApiException('Terjadi kesalahan jaringan${status != null ? ' ($status)' : ''}.', status: status);
    }
  }
}
