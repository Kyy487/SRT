import 'package:flutter/material.dart';

import 'app.dart';
import 'core/api/api_client.dart';
import 'core/config.dart';
import 'core/state/app_state.dart';
import 'data/api_repository.dart';
import 'data/mock_repository.dart';
import 'data/repository.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();

  final Repository repo;
  ApiClient? client;
  if (Config.useMock) {
    repo = MockRepository();
  } else {
    client = ApiClient();
    repo = ApiRepository(client);
  }

  final state = AppState(repo);
  client?.onUnauthorized = state.forceLogout;
  state.boot();

  runApp(SrtApp(state: state));
}
