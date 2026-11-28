<?php
declare(strict_types=1);
require __DIR__ . '/../src/SdrActivity.php';

use OneGTMLab\SdrActivity\SdrActivity;

$fail = 0;
function check(string $name, bool $ok): void { global $fail; echo ($ok ? 'ok   ' : 'FAIL ') . $name . "\n"; if (!$ok) { $fail++; } }
function throws(callable $f): bool { try { $f(); return false; } catch (InvalidArgumentException $e) { return true; } }

$csv = "rep,date,type\nAna,2026-11-02,call\nAna,2026-11-02,call\nAna,2026-11-02,email\nAna,2026-11-03,linkedin\nBen,2026-11-02,email\nBen,2026-11-02,meeting\n";
$by = SdrActivity::fromCsv($csv);
check('two reps sorted', array_keys($by) === ['Ana', 'Ben']);
check('Ana counts', $by['Ana']['call'] === 2 && $by['Ana']['email'] === 1 && $by['Ana']['linkedin'] === 1);
check('Ana active on 2 days', count($by['Ana']['days']) === 2);
check('Ben active on 1 day', count($by['Ben']['days']) === 1);
$r = SdrActivity::report($by);
check('Ana per active day is 2.0', (bool) preg_match('/^Ana\s.*\s2\.0$/m', $r));
check('Ben per active day is 2.0', (bool) preg_match('/^Ben\s.*\s2\.0$/m', $r));
check('mix adds to 6 activities', SdrActivity::mix($by) === "mix: call 33.3%, email 33.3%, linkedin 16.7%, meeting 16.7%\n");
check('unknown type rejected', throws(fn () => SdrActivity::fromCsv("rep,date,type\nA,2026-11-02,fax\n")));
check('bad date rejected', throws(fn () => SdrActivity::fromCsv("rep,date,type\nA,2026-13-40,call\n")));
check('missing column rejected', throws(fn () => SdrActivity::fromCsv("rep,type\nA,call\n")));
echo $r, SdrActivity::mix($by);
exit($fail);
