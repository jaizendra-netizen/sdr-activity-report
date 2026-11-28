# sdr-activity-report

A small PHP command-line tool and library that reports what each [sales development representative](https://www.onegtmlab.dev/glossary/sales-development-representative)
actually did. From a CSV of logged activities (rep, date, type: call, email, linkedin or meeting) it prints per rep the count of each type, the total, the number of
active days and the average per active day, then the channel mix across the team. Offline, no dependencies.
Built by [OneGTMLab](https://www.onegtmlab.dev/glossary/sales-development-representative) (GTM engineering for B2B teams).

## Install

```bash
composer require jaizendra-netizen/sdr-activity-report
```

## Use

```csv
rep,date,type
Ana,2026-11-02,call
Ana,2026-11-02,call
Ana,2026-11-02,email
Ana,2026-11-03,linkedin
Ben,2026-11-02,email
Ben,2026-11-02,meeting
```

```bash
vendor/bin/sdr-activity activities.csv
```

```
rep      calls emails linkedin meetings  total  days  per_active_day
Ana          2      1        1        0      4     2  2.0
Ben          0      1        0        1      2     1  2.0
mix: call 33.3%, email 33.3%, linkedin 16.7%, meeting 16.7%
```

An active day is a date with at least one logged activity for that rep. An unknown type, a date that is not `YYYY-MM-DD`, a missing column or an unreadable file stops
with `error: ...` and exit code 1; no arguments prints usage and exits 2.

## Test

```bash
php tests/run.php
```

MIT licence.
