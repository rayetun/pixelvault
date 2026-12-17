# Performance bench

The readme makes one quantified claim, in the "Architecture: Virtual Taxonomy"
section. This is what backs it. Re-run it before any release that changes a
folder, counts or grid query, and update the readme if the numbers move.

```sh
export WP_ROOT="/path/to/wordpress"
php tools/bench/seed.php      # ~100 s: 10,000 attachments in 25 folders
php tools/bench/bench.php     # prints the table below
php tools/bench/cleanup.php   # removes every row the seed wrote
```

`seed.php` tags everything it writes with a `_pvbench` meta key, and
`cleanup.php` works from that tag rather than from a saved id range, so it
still cleans up if the seed died part way. Run cleanup even if the bench
failed.

Each case runs nine times from a flushed cache. "cold" is the first run, which
pays for the InnoDB buffer pool warming up; the median is of the other eight.

## 2026-12-17 - 10,042 attachments, 54 folders, WordPress 7.2, PHP 8.2, MySQL 8.4

| | cold | median | SQL |
|---|---|---|---|
| Sidebar counts (every folder + totals) | 526 ms | **315 ms** | 4 |
| Smart-filter counts (all four) | 1258 ms | **985 ms** | 13 |
| Grid: open a folder | 226 ms | **18 ms** | 10 |
| Grid: All Files (no filter) | 21 ms | **21 ms** | 7 |
| Grid: Recent Uploads | 15 ms | **15 ms** | 9 |
| Grid: Unused Images | 48 ms | **46 ms** | 9 |
| Grid: Large Files | 64 ms | **53 ms** | 9 |
| Grid: Missing Alt Text | 401 ms | **398 ms** | 8 |

Both count queries are cached for 120 seconds, so a visitor pays them once
every two minutes, not once per click.

Two of these are worth revisiting: Missing Alt Text costs 398 ms because
`NOT EXISTS` on `_wp_attachment_image_alt` cannot use an index, and the four
smart-filter counts cost 985 ms between them because each runs its own
`COUNT(*)` over the library.
