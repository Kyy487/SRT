import 'package:flutter/material.dart';

import '../../data/repository.dart';
import '../state/app_state.dart';

/// Pola muat data: menyimpan Future, bisa dimuat ulang (retry / tarik-untuk-segarkan).
///
///   class _S extends State&lt;S&gt; with Loader&lt;S, Foo&gt; {
///     @override Future&lt;Foo&gt; fetch(Repository r) => r.foo();
///   }
mixin Loader<W extends StatefulWidget, T> on State<W> {
  late Future<T> future;

  Future<T> fetch(Repository repo);

  Repository get repo => AppScope.read(context).repo;

  @override
  void initState() {
    super.initState();
    future = fetch(repo);
  }

  void reload() => setState(() => future = fetch(repo));

  Future<void> refresh() async {
    reload();
    try {
      await future;
    } catch (_) {
      // error ditampilkan oleh FutureView
    }
  }
}
