import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/public_weather_card.dart';
import '../../data/models.dart';
import '../../data/repository.dart';

void showAnnouncement(BuildContext context, Announcement a) {
  showModalBottomSheet<void>(
    context: context,
    backgroundColor: Tk.card,
    showDragHandle: true,
    isScrollControlled: true,
    builder: (c) => SafeArea(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(24, 0, 24, 24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              StatusBadge.status(a.priorityLabel, a.priority),
              const SizedBox(width: 8),
              Text(tgl(a.publishedAt), style: Ts.caption()),
            ]),
            const SizedBox(height: 10),
            Text(a.title, style: Ts.title()),
            const SizedBox(height: 10),
            Flexible(child: SingleChildScrollView(child: Text(a.content, style: Ts.body()))),
            if (a.author != null) ...[
              const SizedBox(height: 12),
              Text('Oleh ${a.author}', style: Ts.caption()),
            ],
          ],
        ),
      ),
    ),
  );
}

/// Tab "Info": pengumuman + kalender.
class InfoScreen extends StatefulWidget {
  const InfoScreen({super.key});

  @override
  State<InfoScreen> createState() => _InfoScreenState();
}

class _InfoScreenState extends State<InfoScreen> {
  int _tab = 0;
  final _ann = GlobalKey<_AnnouncementListState>();
  final _evt = GlobalKey<_EventListState>();

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Info RT',
        onRefresh: () async {
          _ann.currentState?.reload();
          _evt.currentState?.reload();
        },
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const PublicWeatherCard(),
            const SizedBox(height: 12),
            FilterChips(labels: const ['Pengumuman', 'Kalender'], selected: _tab, onSelected: (i) => setState(() => _tab = i)),
            const SizedBox(height: 12),
            Offstage(offstage: _tab != 0, child: AnnouncementList(key: _ann)),
            Offstage(offstage: _tab != 1, child: EventList(key: _evt)),
          ],
        ),
      );
}

class AnnouncementList extends StatefulWidget {
  const AnnouncementList({super.key});

  @override
  State<AnnouncementList> createState() => _AnnouncementListState();
}

class _AnnouncementListState extends State<AnnouncementList> with Loader<AnnouncementList, List<Announcement>> {
  @override
  Future<List<Announcement>> fetch(Repository r) => r.announcements();

  @override
  Widget build(BuildContext context) => FutureView<List<Announcement>>(
        future: future,
        onRetry: reload,
        builder: (context, list) => list.isEmpty
            ? const EmptyState('Belum ada pengumuman')
            : Column(
                children: [
                  for (final a in list) ...[
                    ListRowTile(
                      icon: Icons.notifications_none,
                      title: a.title,
                      subtitle: tgl(a.publishedAt),
                      trailing: a.priority == 'normal' ? null : StatusBadge.status(a.priorityLabel, a.priority),
                      onTap: () => showAnnouncement(context, a),
                    ),
                    const SizedBox(height: 10),
                  ],
                ],
              ),
      );
}

class EventList extends StatefulWidget {
  const EventList({super.key});

  @override
  State<EventList> createState() => _EventListState();
}

class _EventListState extends State<EventList> with Loader<EventList, List<EventItem>> {
  @override
  Future<List<EventItem>> fetch(Repository r) => r.events();

  @override
  Widget build(BuildContext context) => FutureView<List<EventItem>>(
        future: future,
        onRetry: reload,
        builder: (context, list) => list.isEmpty
            ? const EmptyState('Belum ada kegiatan', icon: Icons.event_outlined)
            : Column(
                children: [
                  for (final e in list) ...[
                    SrtCard(
                      padding: const EdgeInsets.all(12),
                      child: Row(
                        children: [
                          Container(
                            width: 52,
                            constraints: const BoxConstraints(minHeight: 52),
                            padding: const EdgeInsets.symmetric(vertical: 6),
                            decoration: BoxDecoration(color: Tk.primarySoft, borderRadius: BorderRadius.circular(10)),
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Text('${e.start?.day ?? '-'}', style: Ts.subtitle(Tk.primaryStrong)),
                                FittedBox(
                                  fit: BoxFit.scaleDown,
                                  child: Text(
                                    e.start == null ? '' : tgl(e.start).split(' ').last.toUpperCase(),
                                    style: Ts.caption(Tk.primaryStrong),
                                    maxLines: 1,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(e.title, style: Ts.subtitle()),
                                Text(
                                  [if (e.start != null) tglJam(e.start), if (e.location != null) e.location!].join(' · '),
                                  style: Ts.caption(),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 10),
                  ],
                ],
              ),
      );
}

class CalendarScreen extends StatelessWidget {
  const CalendarScreen({super.key});

  @override
  Widget build(BuildContext context) => const SrtScaffold(title: 'Kalender Kegiatan', child: EventList());
}
