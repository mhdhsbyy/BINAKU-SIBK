# SIBK — Sistem Informasi Bimbingan Konseling

## Stack
- **PHP** — no framework, no Composer, no package manager
- **MySQL** — database `sibk`, config in `models/database.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` constants)
- **Chart.js, Font Awesome, Google Fonts (Poppins)** — loaded via CDN in views

## Architecture
- **`index.php`** — entry point (login page). POST goes to `auth/login.php` `Login::login()`.
- **`auth/`** — `login.php` (uses prepared statements + `password_verify`), `logout.php` (destroys session, redirects to `../index.php`)
- **`controller/`** — plain PHP classes (`Siswa`, `Pelanggaran`, `PoinPelanggaran`, `Konseling`) instantiated in views. Not routing-based.
- **`models/database.php`** — custom query-builder class (`table()` → `where()` → `get()`/`first()`/`insert()`/`update()`/`delete()`). Also exposes `query($sql)` for raw SQL.
- **`models/query.sql`** — full schema + seed data. Create + run this to bootstrap.
- **`views/`** — PHP templates with inline `<style>`; each includes `../layouts/sidebar.php`. Session guard at top of each page.
- **`src/style/sidebar.css`** + `global.css`; sidebar collapse state persisted in `localStorage`.

## Schema (6 tables)
`guru_bk` → `siswa` → `poin_pelanggaran` + `pelanggaran` + `konseling` → `konseling_siswa` + `perkembangan_siswa`

## Path quirks
- `auth/login.php` requires `models/database.php` (relative to repo root)
- `controller/*.php` uses `require_once __DIR__ . '/../models/database.php'`
- Views inside subdirectories use `../../controller/...` and `../../src/style/...`
- View directory names contain spaces: `kelola siswa/`, `konseling siswa/`, `poin pelanggaran/`

## Security notes
- Login uses prepared statements + `password_verify` (good).
- Many controller methods interpolate variables directly into raw SQL (e.g., `LIMIT $limit OFFSET $offset`). Values are cast to `(int)` as minimal sanitization, but `$konselingId` in `getSiswaByKonselingId` is not.

## Known gaps
- No test framework, no CI, no build tooling.
- `perkembangan_siswa` table exists in schema but the sidebar link points to `#` (no page yet).
- Config uses `define()` constants (global scope).

## Development
- Run on any PHP-capable web server pointing doc root to repo root.
- Import `models/query.sql` to create DB and seed test data.
- Test login: seed a `guru_bk` row with `password_hash('...', PASSWORD_DEFAULT)`.
