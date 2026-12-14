import 'dart:typed_data';

import 'package:flutter/material.dart';

import '../../data/models.dart';
import '../state/app_state.dart';
import '../theme/tokens.dart';
import 'ui_basics.dart';
import 'ui_forms.dart';

Future<T?> push<T>(BuildContext context, Widget page) =>
    Navigator.of(context).push<T>(MaterialPageRoute<T>(builder: (_) => page));

/// Kerangka layar: judul + tombol kembali otomatis + isi yang bisa di-scroll.
class SrtScaffold extends StatelessWidget {
  const SrtScaffold({
    super.key,
    required this.title,
    required this.child,
    this.bottom,
    this.fab,
    this.onRefresh,
    this.scroll = true,
    this.trailing,
  });

  final String title;
  final Widget child;
  final Widget? bottom;
  final Widget? fab;
  final Future<void> Function()? onRefresh;
  final bool scroll;
  final Widget? trailing;

  @override
  Widget build(BuildContext context) {
    final canPop = Navigator.of(context).canPop();
    Widget body = child;
    if (scroll) {
      final bottomPad = fab != null || bottom != null ? 96.0 : 24.0;
      body = SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: EdgeInsets.fromLTRB(Tk.pagePad, 8, Tk.pagePad, bottomPad),
        child: child,
      );
      if (onRefresh != null) {
        body = RefreshIndicator(color: Tk.primary, onRefresh: onRefresh!, child: body);
      }
    }
    return Scaffold(
      backgroundColor: Tk.surface,
      floatingActionButton: fab,
      bottomNavigationBar: bottom == null
          ? null
          : AnimatedPadding(
              padding: EdgeInsets.only(bottom: MediaQuery.viewInsetsOf(context).bottom),
              duration: const Duration(milliseconds: 180),
              curve: Curves.easeOut,
              child: bottom!,
            ),
      body: SafeArea(
        bottom: bottom == null,
        child: Column(
          children: [
            if (title.isNotEmpty || canPop)
              Padding(
                padding: const EdgeInsets.fromLTRB(Tk.pagePad, 12, Tk.pagePad, 12),
                child: Row(
                  children: [
                    if (canPop)
                      IconButton(
                        onPressed: () => Navigator.of(context).maybePop(),
                        icon: const Icon(Icons.chevron_left, size: 28, color: Tk.text),
                        tooltip: 'Kembali',
                        padding: EdgeInsets.zero,
                        constraints: const BoxConstraints(minWidth: 44, minHeight: 44),
                        visualDensity: VisualDensity.compact,
                      ),
                    if (canPop) const SizedBox(width: 4),
                    Expanded(child: Text(title, style: Ts.title(), maxLines: 1, overflow: TextOverflow.ellipsis)),
                    if (trailing != null) trailing!,
                  ],
                ),
              ),
            Expanded(child: body),
          ],
        ),
      ),
    );
  }
}

class SrtFab extends StatelessWidget {
  const SrtFab({super.key, required this.onPressed});
  final VoidCallback onPressed;

  @override
  Widget build(BuildContext context) => SizedBox(
        width: 56,
        height: 56,
        child: FloatingActionButton(
          onPressed: onPressed,
          backgroundColor: Tk.primary,
          foregroundColor: Tk.onPrimary,
          elevation: 2,
          shape: const CircleBorder(),
          child: const Icon(Icons.add, size: 26),
        ),
      );
}

// ---------------------------------------------------------------- navigasi bawah
class NavDef {
  const NavDef(this.icon, this.label);
  final IconData icon;
  final String label;
}

class SrtBottomNav extends StatelessWidget {
  const SrtBottomNav({super.key, required this.items, required this.index, required this.onTap});
  final List<NavDef> items;
  final int index;
  final ValueChanged<int> onTap;

  @override
  Widget build(BuildContext context) => Container(
        decoration: const BoxDecoration(color: Tk.card, border: Border(top: BorderSide(color: Tk.border))),
        child: SafeArea(
          top: false,
          child: SizedBox(
            height: 68,
            child: Row(
              children: [
                for (var i = 0; i < items.length; i++)
                  Expanded(
                    child: InkWell(
                      onTap: () => onTap(i),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Container(
                            width: 48,
                            height: 28,
                            decoration: BoxDecoration(
                              color: i == index ? Tk.primarySoft : Colors.transparent,
                              borderRadius: BorderRadius.circular(14),
                            ),
                            child: Icon(items[i].icon, size: 22, color: i == index ? Tk.primaryStrong : Tk.textMuted),
                          ),
                          const SizedBox(height: 4),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 2),
                            child: Text(
                              items[i].label,
                              style: Ts.caption(i == index ? Tk.primaryStrong : Tk.textMuted),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              textAlign: TextAlign.center,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
              ],
            ),
          ),
        ),
      );
}

/// Cangkang tab: IndexedStack agar state tiap tab terjaga.
class TabShell extends StatefulWidget {
  const TabShell({super.key, required this.items, required this.pages});
  final List<NavDef> items;
  final List<Widget> pages;

  @override
  State<TabShell> createState() => _TabShellState();
}

class _TabShellState extends State<TabShell> {
  int _i = 0;

  @override
  Widget build(BuildContext context) => Scaffold(
        backgroundColor: Tk.surface,
        body: IndexedStack(index: _i, children: widget.pages),
        bottomNavigationBar: SrtBottomNav(items: widget.items, index: _i, onTap: (v) => setState(() => _i = v)),
      );
}

// ---------------------------------------------------------------- async
class ErrorBox extends StatelessWidget {
  const ErrorBox(this.message, {super.key, this.onRetry});
  final String message;
  final VoidCallback? onRetry;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 40),
        child: Column(
          children: [
            const Icon(Icons.cloud_off_outlined, size: 36, color: Tk.primarySoft),
            const SizedBox(height: 8),
            Text(message, style: Ts.body(Tk.textMuted), textAlign: TextAlign.center),
            if (onRetry != null) ...[
              const SizedBox(height: 12),
              SrtButton(label: 'Coba lagi', onPressed: onRetry, secondary: true, expand: false),
            ],
          ],
        ),
      );
}

class FutureView<T> extends StatelessWidget {
  const FutureView({super.key, required this.future, required this.builder, this.onRetry});
  final Future<T> future;
  final Widget Function(BuildContext context, T data) builder;
  final VoidCallback? onRetry;

  @override
  Widget build(BuildContext context) => FutureBuilder<T>(
        future: future,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) {
            return const Padding(
              padding: EdgeInsets.symmetric(vertical: 56),
              child: Center(child: CircularProgressIndicator(color: Tk.primary)),
            );
          }
          if (snap.hasError) return ErrorBox(errorText(snap.error!), onRetry: onRetry);
          return builder(context, snap.data as T);
        },
      );
}

// ---------------------------------------------------------------- gambar bertoken
class PhotoPlaceholder extends StatelessWidget {
  const PhotoPlaceholder(this.label, {super.key, this.height = 110});
  final String label;
  final double height;

  @override
  Widget build(BuildContext context) => Container(
        height: height,
        width: double.infinity,
        decoration: BoxDecoration(
          color: Tk.primarySoft,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: Tk.border),
        ),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.image_outlined, size: 28, color: Tk.primaryStrong),
            const SizedBox(height: 6),
            Text(label, style: Ts.caption(Tk.primaryStrong)),
          ],
        ),
      );
}

/// Gambar dari endpoint API yang butuh token (bukti transfer, foto KK, dst).
class AuthImage extends StatefulWidget {
  const AuthImage({super.key, required this.path, required this.label, this.height = 160});
  final String path;
  final String label;
  final double height;

  @override
  State<AuthImage> createState() => _AuthImageState();
}

class _AuthImageState extends State<AuthImage> {
  Future<Uint8List?>? _f;

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _f ??= AppScope.repo(context).fileBytes(widget.path);
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Uint8List?>(
        future: _f,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) {
            return Container(
              height: widget.height,
              alignment: Alignment.center,
              decoration: BoxDecoration(color: Tk.primarySoft, borderRadius: BorderRadius.circular(10)),
              child: const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Tk.primary)),
            );
          }
          final Uint8List? bytes = snap.data;
          if (bytes == null) return PhotoPlaceholder(widget.label, height: widget.height);
          return GestureDetector(
            onTap: () => showDialog<void>(
              context: context,
              builder: (c) => Dialog(
                backgroundColor: Colors.black,
                insetPadding: EdgeInsets.zero,
                child: InteractiveViewer(child: Image.memory(bytes, fit: BoxFit.contain)),
              ),
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(10),
              child: Image.memory(
                bytes,
                height: widget.height,
                width: double.infinity,
                fit: BoxFit.cover,
                errorBuilder: (_, __, ___) => PhotoPlaceholder('${widget.label} (bukan gambar)', height: widget.height),
              ),
            ),
          );
        },
      );
}

/// Jalankan aksi async dengan penanganan error seragam. true bila sukses.
Future<bool> runAction(BuildContext context, Future<void> Function() action, {String? success}) async {
  try {
    await action();
    if (context.mounted && success != null) showSnack(context, success);
    return true;
  } catch (e) {
    if (context.mounted) showSnack(context, errorText(e), error: true);
    return false;
  }
}

String letterStatusHint(Letter l) {
  switch (l.status) {
    case 'menunggu_verifikasi':
      return 'Menunggu pengurus memeriksa permohonan.';
    case 'diproses':
      return 'Permohonan sedang diproses pengurus.';
    case 'selesai':
      return 'Surat sudah terbit dan dapat diunduh.';
    case 'ditolak':
      return 'Permohonan ditolak.';
    default:
      return '';
  }
}
