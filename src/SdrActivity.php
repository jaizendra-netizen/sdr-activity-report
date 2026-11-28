<?php
declare(strict_types=1);

namespace OneGTMLab\SdrActivity;

/** Activity per rep from a CSV of rep,date,type (type: call, email, linkedin or meeting). */
final class SdrActivity
{
    public const TYPES = ['call', 'email', 'linkedin', 'meeting'];

    /** @return array<string, array{call:int,email:int,linkedin:int,meeting:int,days:array<string,true>}> */
    public static function fromCsv(string $csv): array
    {
        $lines = preg_split('/\r\n|\n|\r/', trim($csv)) ?: [];
        if (count($lines) < 2) {
            throw new \InvalidArgumentException('need a header row and at least one activity');
        }
        $head = array_map(fn ($h) => strtolower(trim($h)), str_getcsv(array_shift($lines), ',', '"', ''));
        $ri = array_search('rep', $head, true);
        $di = array_search('date', $head, true);
        $ti = array_search('type', $head, true);
        if ($ri === false || $di === false || $ti === false) {
            throw new \InvalidArgumentException('the CSV needs rep, date and type columns');
        }
        $out = [];
        foreach ($lines as $n => $line) {
            if (trim($line) === '') {
                continue;
            }
            $f = str_getcsv($line, ',', '"', '');
            $type = strtolower(trim($f[$ti] ?? ''));
            if (!in_array($type, self::TYPES, true)) {
                throw new \InvalidArgumentException('line ' . ($n + 2) . ": unknown type '" . ($f[$ti] ?? '') . "' (use call, email, linkedin, meeting)");
            }
            $date = trim($f[$di] ?? '');
            $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if ($d === false || $d->format('Y-m-d') !== $date) {
                throw new \InvalidArgumentException('line ' . ($n + 2) . ": bad date '$date' (use YYYY-MM-DD)");
            }
            $rep = trim($f[$ri] ?? '');
            $out[$rep] ??= ['call' => 0, 'email' => 0, 'linkedin' => 0, 'meeting' => 0, 'days' => []];
            $out[$rep][$type]++;
            $out[$rep]['days'][$date] = true;
        }
        ksort($out, SORT_NATURAL | SORT_FLAG_CASE);
        return $out;
    }

    /** @param array<string, array{call:int,email:int,linkedin:int,meeting:int,days:array<string,true>}> $by */
    public static function report(array $by): string
    {
        $o = sprintf("%-8s %5s %6s %8s %8s %6s %5s  %s\n", 'rep', 'calls', 'emails', 'linkedin', 'meetings', 'total', 'days', 'per_active_day');
        foreach ($by as $rep => $c) {
            $total = $c['call'] + $c['email'] + $c['linkedin'] + $c['meeting'];
            $days = count($c['days']);
            $o .= sprintf("%-8s %5d %6d %8d %8d %6d %5d  %.1f\n", $rep, $c['call'], $c['email'], $c['linkedin'], $c['meeting'], $total, $days, $days === 0 ? 0 : $total / $days);
        }
        return $o;
    }

    /** Share of each channel across all reps, e.g. "call 40.0%, email 35.0%". */
    public static function mix(array $by): string
    {
        $sum = array_fill_keys(self::TYPES, 0);
        foreach ($by as $c) {
            foreach (self::TYPES as $t) {
                $sum[$t] += $c[$t];
            }
        }
        $all = array_sum($sum);
        $parts = [];
        foreach ($sum as $t => $v) {
            $parts[] = sprintf('%s %.1f%%', $t, $all === 0 ? 0 : 100 * $v / $all);
        }
        return 'mix: ' . implode(', ', $parts) . "\n";
    }
}
