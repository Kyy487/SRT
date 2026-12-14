import 'package:flutter/material.dart';

import '../theme/tokens.dart';

// ---------------------------------------------------------------- kartu
class SrtCard extends StatelessWidget {
  const SrtCard({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(16),
    this.color = Tk.card,
    this.border = true,
    this.onTap,
    this.radius = Tk.r12,
  });

  final Widget child;
  final EdgeInsetsGeometry padding;
  final Color color;
  final bool border;
  final VoidCallback? onTap;
  final double radius;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: color,
      clipBehavior: Clip.antiAlias,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(radius),
        side: border ? const BorderSide(color: Tk.border) : BorderSide.none,
      ),
      child: InkWell(onTap: onTap, child: Padding(padding: padding, child: child)),
    );
  }
}

// ---------------------------------------------------------------- tombol
class SrtButton extends StatelessWidget {
  const SrtButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.secondary = false,
    this.loading = false,
    this.expand = true,
  });

  final String label;
  final VoidCallback? onPressed;
  final bool secondary;
  final bool loading;
  final bool expand;

  @override
  Widget build(BuildContext context) {
    final shape = RoundedRectangleBorder(borderRadius: BorderRadius.circular(Tk.r8));
    final size = Size(expand ? double.infinity : 0, 48);
    final spinner = SizedBox(
      width: 18,
      height: 18,
      child: CircularProgressIndicator(strokeWidth: 2, color: secondary ? Tk.primary : Tk.onPrimary),
    );
    final text = Text(label, style: Ts.label(secondary ? Tk.primary : Tk.onPrimary));
    final cb = loading ? null : onPressed;

    if (secondary) {
      return OutlinedButton(
        onPressed: cb,
        style: OutlinedButton.styleFrom(
          minimumSize: size,
          shape: shape,
          backgroundColor: Tk.card,
          foregroundColor: Tk.primary,
          side: const BorderSide(color: Tk.primary),
        ),
        child: loading ? spinner : text,
      );
    }
    return FilledButton(
      onPressed: cb,
      style: FilledButton.styleFrom(
        minimumSize: size,
        shape: shape,
        backgroundColor: Tk.primary,
        foregroundColor: Tk.onPrimary,
        disabledBackgroundColor: Tk.primarySoft,
      ),
      child: loading ? spinner : text,
    );
  }
}

// ---------------------------------------------------------------- badge
enum BadgeKind { success, warning, danger, info, neutral }

BadgeKind kindFor(String status) {
  switch (status) {
    case 'selesai':
    case 'lunas':
    case 'verified':
    case 'approved':
      return BadgeKind.success;
    case 'diproses':
    case 'menunggu_verifikasi':
    case 'pending':
    case 'belum_bayar':
    case 'dilaporkan':
    case 'penting':
      return BadgeKind.warning;
    case 'baru':
    case 'sebagian':
    case 'normal':
      return BadgeKind.info;
    case 'ditolak':
    case 'rejected':
    case 'darurat':
    case 'unverified':
      return BadgeKind.danger;
    default:
      return BadgeKind.neutral;
  }
}

class StatusBadge extends StatelessWidget {
  const StatusBadge(this.label, this.kind, {super.key});
  factory StatusBadge.status(String label, String status, {Key? key}) =>
      StatusBadge(label, kindFor(status), key: key);

  final String label;
  final BadgeKind kind;

  @override
  Widget build(BuildContext context) {
    final (Color bg, Color fg, Color? border) = switch (kind) {
      BadgeKind.success => (Tk.successSoft, Tk.success, null),
      BadgeKind.warning => (Tk.warningSoft, Tk.warning, null),
      BadgeKind.danger => (Tk.dangerSoft, Tk.danger, null),
      BadgeKind.info => (Tk.primarySoft, Tk.primaryStrong, null),
      BadgeKind.neutral => (Tk.surface, Tk.textMuted, Tk.border),
    };
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(999),
        border: border == null ? null : Border.all(color: border),
      ),
      child: Text(label, style: Ts.caption(fg)),
    );
  }
}

// ---------------------------------------------------------------- ikon & baris
class IconBox extends StatelessWidget {
  const IconBox(this.icon, {super.key, this.size = 40, this.bg = Tk.primarySoft, this.fg = Tk.primaryStrong});
  final IconData icon;
  final double size;
  final Color bg;
  final Color fg;

  @override
  Widget build(BuildContext context) => Container(
        width: size,
        height: size,
        decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(10)),
        child: Icon(icon, size: size * 0.55, color: fg),
      );
}

class ListRowTile extends StatelessWidget {
  const ListRowTile({
    super.key,
    required this.icon,
    required this.title,
    this.subtitle,
    this.trailing,
    this.onTap,
    this.showChevron = false,
  });

  final IconData icon;
  final String title;
  final String? subtitle;
  final Widget? trailing;
  final VoidCallback? onTap;
  final bool showChevron;

  @override
  Widget build(BuildContext context) {
    return SrtCard(
      padding: const EdgeInsets.all(12),
      onTap: onTap,
      child: Row(
        children: [
          IconBox(icon),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(title, style: Ts.subtitle()),
                if (subtitle != null && subtitle!.isNotEmpty) ...[
                  const SizedBox(height: 2),
                  Text(subtitle!, style: Ts.caption()),
                ],
              ],
            ),
          ),
          if (trailing != null) ...[const SizedBox(width: 8), trailing!],
          if (trailing == null && (showChevron || onTap != null))
            const Icon(Icons.chevron_right, size: 18, color: Tk.textMuted),
        ],
      ),
    );
  }
}

class SectionTitle extends StatelessWidget {
  const SectionTitle(this.title, {super.key, this.action, this.onAction});
  final String title;
  final String? action;
  final VoidCallback? onAction;

  @override
  Widget build(BuildContext context) => Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(title, style: Ts.subtitle()),
          if (action != null)
            GestureDetector(onTap: onAction, child: Text(action!, style: Ts.label(Tk.primary))),
        ],
      );
}

class StatItem {
  const StatItem(this.value, this.label, [this.color = Tk.text]);
  final String value;
  final String label;
  final Color color;
}

class StatStrip extends StatelessWidget {
  const StatStrip(this.items, {super.key});
  final List<StatItem> items;

  @override
  Widget build(BuildContext context) => Row(
        children: [
          for (var i = 0; i < items.length; i++) ...[
            if (i > 0) const SizedBox(width: 10),
            Expanded(
              child: SrtCard(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(items[i].value, style: Ts.title(items[i].color), maxLines: 1, overflow: TextOverflow.ellipsis),
                    const SizedBox(height: 2),
                    Text(items[i].label, style: Ts.caption()),
                  ],
                ),
              ),
            ),
          ],
        ],
      );
}

// ---------------------------------------------------------------- chips
class FilterChips extends StatelessWidget {
  const FilterChips({super.key, required this.labels, required this.selected, required this.onSelected});
  final List<String> labels;
  final int selected;
  final ValueChanged<int> onSelected;

  @override
  Widget build(BuildContext context) => Wrap(
        spacing: 8,
        runSpacing: 8,
        children: [
          for (var i = 0; i < labels.length; i++)
            Semantics(
              button: true,
              selected: i == selected,
              child: InkWell(
                onTap: () => onSelected(i),
                borderRadius: BorderRadius.circular(999),
                child: Container(
                  constraints: const BoxConstraints(minHeight: 44),
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                  decoration: BoxDecoration(
                    color: i == selected ? Tk.primary : Tk.card,
                    borderRadius: BorderRadius.circular(999),
                    border: i == selected ? null : Border.all(color: Tk.border),
                  ),
                  child: Center(
                    widthFactor: 1,
                    child: Text(labels[i], style: Ts.label(i == selected ? Tk.onPrimary : Tk.text)),
                  ),
                ),
              ),
            ),
        ],
      );
}

// ---------------------------------------------------------------- baris kecil
class KvRow extends StatelessWidget {
  const KvRow(this.k, this.v, {super.key, this.bold = false});
  final String k;
  final String v;
  final bool bold;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(k, style: Ts.body(Tk.textMuted)),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                v,
                textAlign: TextAlign.right,
                style: bold ? Ts.subtitle(Tk.primary) : Ts.body(),
              ),
            ),
          ],
        ),
      );
}

class CheckRow extends StatelessWidget {
  const CheckRow(this.text, {super.key, this.ok = true});
  final String text;
  final bool ok;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          children: [
            Container(
              width: 18,
              height: 18,
              decoration: BoxDecoration(color: ok ? Tk.success : Tk.border, shape: BoxShape.circle),
              child: const Icon(Icons.check, size: 11, color: Tk.onPrimary),
            ),
            const SizedBox(width: 8),
            Expanded(child: Text(text, style: Ts.body())),
          ],
        ),
      );
}

class ProgressLine extends StatelessWidget {
  const ProgressLine(this.value, {super.key, this.color = Tk.primary});
  final double value;
  final Color color;

  @override
  Widget build(BuildContext context) => ClipRRect(
        borderRadius: BorderRadius.circular(4),
        child: LinearProgressIndicator(
          value: value.clamp(0.0, 1.0),
          minHeight: 8,
          backgroundColor: Tk.primarySoft,
          valueColor: AlwaysStoppedAnimation(color),
        ),
      );
}

class LabeledProgress extends StatelessWidget {
  const LabeledProgress(this.label, this.count, this.fraction, {super.key});
  final String label;
  final int count;
  final double fraction;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Column(
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [Text(label, style: Ts.caption(Tk.text)), Text('$count', style: Ts.caption())],
            ),
            const SizedBox(height: 4),
            ProgressLine(fraction),
          ],
        ),
      );
}

class InfoBanner extends StatelessWidget {
  const InfoBanner(this.text, {super.key, this.icon = Icons.info_outline});
  final String text;
  final IconData icon;

  @override
  Widget build(BuildContext context) => Container(
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(color: Tk.primarySoft, borderRadius: BorderRadius.circular(Tk.r12)),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icon, size: 18, color: Tk.primaryStrong),
            const SizedBox(width: 10),
            Expanded(child: Text(text, style: Ts.caption(Tk.primaryStrong))),
          ],
        ),
      );
}

class EmptyState extends StatelessWidget {
  const EmptyState(this.text, {super.key, this.icon = Icons.inbox_outlined});
  final String text;
  final IconData icon;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 48),
        child: Column(
          children: [
            Icon(icon, size: 36, color: Tk.primarySoft),
            const SizedBox(height: 8),
            Text(text, style: Ts.body(Tk.textMuted), textAlign: TextAlign.center),
          ],
        ),
      );
}

class Avatar extends StatelessWidget {
  const Avatar(this.text, {super.key, this.size = 48});
  final String text;
  final double size;

  @override
  Widget build(BuildContext context) => Container(
        width: size,
        height: size,
        alignment: Alignment.center,
        decoration: const BoxDecoration(color: Tk.primarySoft, shape: BoxShape.circle),
        child: Text(text, style: Ts.subtitle(Tk.primaryStrong)),
      );
}

/// Timeline vertikal sederhana (titik + teks).
class TimelineStep extends StatelessWidget {
  const TimelineStep(this.title, this.subtitle, {super.key, this.done = true});
  final String title;
  final String subtitle;
  final bool done;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 6),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: 24,
              height: 24,
              decoration: BoxDecoration(color: done ? Tk.success : Tk.border, shape: BoxShape.circle),
              child: Icon(done ? Icons.check : Icons.more_horiz, size: 14, color: Tk.onPrimary),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title, style: Ts.label()),
                  if (subtitle.isNotEmpty) Text(subtitle, style: Ts.caption()),
                ],
              ),
            ),
          ],
        ),
      );
}
