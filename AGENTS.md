# SIBK — Sistem Informasi Bimbingan Konseling

## Stack
- **PHP** — no framework, no Composer, no package manager
- **MySQL** — database `sibk`, config in `models/database.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` constants, guarded by `if (!defined(...))`)
- **Chart.js** — CDN-loaded only on `views/dashboard/dashboard.php`
- **Font Awesome, Google Fonts (Poppins)** — CDN in views
- **FPDF** — `vendor/fpdf.php`, used by `views/perkembangan siswa/cetak_perkembangan_siswa.php`

## Architecture
- **`index.php`** — login page. POST goes to `auth/login.php` `Login::login()`. Requires `models/database.php` (relative path from repo root, **not** `__DIR__`).
- **`auth/`** — `login.php` (prepared statements + `password_verify`), `logout.php` (destroys session, redirects to `../index.php`)
- **`controller/`** — plain PHP classes (`Siswa`, `Pelanggaran`, `PoinPelanggaran`, `Konseling`, `PerkembanganSiswa`) instantiated in views. No routing, no namespaces. Each requires `__DIR__ . '/../models/database.php'`.
- **`controller/crud/`** — standalone scripts (delete, update, change password, profile), included directly via form POST.
- **`models/database.php`** — custom query-builder class: `table()` → `where()` → `get()`/`first()`/`insert()`/`insert_batch()`/`update()`/`delete()`. Also exposes `query($sql)` and `lastInsertId()`. Table/column names are backtick-quoted; values use `real_escape_string`.
- **`models/query.sql`** — full schema dump + seed data. Import to bootstrap.
- **`views/`** — PHP templates with inline `<style>`; each includes `../layouts/sidebar.php`. Session guard at top: `session_start()` + `!isset($_SESSION['user_id'])` → redirect to `../../index.php`.
- **`src/style/sidebar.css`** + `global.css`; sidebar collapse state persisted in `localStorage` key `sidebarMini`.
- **Uploads**: `src/uploads/profile/` (guru BK photos), `src/uploads/konseling/` (konseling attachments). Profile photos named `user_{id}_{timestamp}.ext`, old file deleted on replace.

## Schema (7 tables)
`guru_bk` → `siswa` → `poin_pelanggaran` + `pelanggaran` + `konseling` → `konseling_siswa` + `perkembangan_siswa`

## Path quirks
- View dir names contain spaces: `kelola siswa/`, `konseling siswa/`, `poin pelanggaran/`, `perkembangan siswa/`
- Views inside subdirectories use `../../controller/...` and `../../src/style/...`
- Views set `$activePage` variable before `include '../layouts/sidebar.php'` to highlight nav item
- Controllers use `require_once __DIR__ . '/../models/database.php'`

## Security notes
- Login uses prepared statements + `password_verify` (good).
- Many controller methods interpolate variables directly into raw SQL (e.g., `LIMIT $limit OFFSET $offset`). Values are cast to `(int)` as minimal sanitization, but `$konselingId` in `getSiswaByKonselingId` (`controller/konseling.php:88`) is **not** cast — raw interpolation.

## Known gaps / gotchas
- No test framework, no CI, no build tooling.
- `src/js/index.js` is dead code (broken notification demo, not loaded anywhere).
- `debug_log.txt` and `nul` (empty, 0 bytes) are artifacts in the repo root.
- Session guard redirect path is inconsistent — `views/kelola siswa/kelola_siswa.php:5` uses `index.php` (broken) instead of `../../index.php` (all other views use correct path).

## Seed data
- `admin` / `password` (bcrypt hash in `models/query.sql`)
