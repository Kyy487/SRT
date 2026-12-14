import 'package:flutter/material.dart';

import '../../data/models.dart';
import '../../data/repository.dart';
import '../api/api_client.dart';

enum AuthPhase { booting, loggedOut, needsVerification, warga, pengurus }

/// Status global: siapa yang login dan layar utama mana yang tampil.
class AppState extends ChangeNotifier {
  AppState(this.repo);

  final Repository repo;

  /// Dipakai MaterialApp agar kita bisa menutup semua layar saat logout.
  final GlobalKey<NavigatorState> navKey = GlobalKey<NavigatorState>();

  AuthPhase _phase = AuthPhase.booting;
  AppUser? _user;
  Meta? _meta;

  AuthPhase get phase => _phase;
  AppUser? get user => _user;

  /// Opsi dropdown (jenis surat, kategori, dst). Dimuat sekali.
  Future<Meta> get meta async => _meta ??= await repo.meta();

  Future<void> boot() async {
    try {
      final u = await repo.restoreSession();
      _apply(u);
    } catch (_) {
      _apply(null);
    }
  }

  void _apply(AppUser? u) {
    navKey.currentState?.popUntil((r) => r.isFirst);
    _user = u;
    if (u == null) {
      _phase = AuthPhase.loggedOut;
    } else if (!u.isApproved) {
      _phase = AuthPhase.needsVerification;
    } else {
      _phase = u.isPengurus ? AuthPhase.pengurus : AuthPhase.warga;
    }
    notifyListeners();
  }

  Future<void> login(String email, String password) async => _apply(await repo.login(email, password));

  Future<void> register(Map<String, String> data) async => _apply(await repo.register(data));

  /// Muat ulang profil (mis. setelah pengurus menyetujui verifikasi).
  Future<void> refreshUser() async {
    try {
      _apply(await repo.me());
    } on ApiException catch (e) {
      if (e.isUnauthorized) _apply(null);
    }
  }

  Future<void> logout() async {
    await repo.logout();
    _apply(null);
  }

  /// Dipanggil ApiClient saat token ditolak server.
  void forceLogout() => _apply(null);
}

/// Akses AppState dari widget mana pun: `AppScope.of(context)`.
class AppScope extends InheritedNotifier<AppState> {
  const AppScope({super.key, required AppState state, required super.child}) : super(notifier: state);

  static AppState of(BuildContext context) {
    final scope = context.dependOnInheritedWidgetOfExactType<AppScope>();
    assert(scope != null, 'AppScope tidak ditemukan di atas widget ini');
    return scope!.notifier!;
  }

  /// Seperti [of] tetapi tanpa berlangganan perubahan; aman dipanggil di initState.
  static AppState read(BuildContext context) {
    final scope = context.getInheritedWidgetOfExactType<AppScope>();
    assert(scope != null, 'AppScope tidak ditemukan di atas widget ini');
    return scope!.notifier!;
  }

  static Repository repo(BuildContext context) => of(context).repo;
}
