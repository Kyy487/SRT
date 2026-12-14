import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:srt_mobile/app.dart';
import 'package:srt_mobile/core/state/app_state.dart';
import 'package:srt_mobile/data/mock_repository.dart';

void main() {
  testWidgets('login warga lalu masuk ke Beranda', (tester) async {
    final state = AppState(MockRepository());
    await state.boot();
    await tester.pumpWidget(SrtApp(state: state));
    await tester.pumpAndSettle();

    expect(find.text('SRT Digital'), findsOneWidget);

    await tester.enterText(find.byType(EditableText).at(0), 'warga@srt.test');
    await tester.enterText(find.byType(EditableText).at(1), 'rahasia');
    await tester.tap(find.text('Masuk'));
    await tester.pumpAndSettle(const Duration(seconds: 2));

    expect(find.text('Beranda'), findsWidgets);
    expect(state.phase, AuthPhase.warga);
  });

  testWidgets('akun pengurus masuk ke Dasbor', (tester) async {
    final state = AppState(MockRepository());
    await state.boot();
    await tester.pumpWidget(SrtApp(state: state));
    await tester.pumpAndSettle();

    await tester.enterText(find.byType(EditableText).at(0), 'pengurus@srt.test');
    await tester.enterText(find.byType(EditableText).at(1), 'rahasia');
    await tester.tap(find.text('Masuk'));
    await tester.pumpAndSettle(const Duration(seconds: 2));

    expect(state.phase, AuthPhase.pengurus);
    expect(find.text('Dasbor'), findsWidgets);
  });
}
