# AGENT.md — Web App Ticketing (Wisata The Nice Park Rumpin)

Dokumen ini adalah panduan wajib bagi AI coding agent (Antigravity) saat membangun, memodifikasi, dan menguji aplikasi **Web App Ticketing – Wisata The Nice Park Rumpin**.

## 1. Ringkasan Proyek & Tech Stack
- **Tujuan:** Aplikasi pemesanan tiket wisata berbasis web untuk **Tiket Umum** dan **Paket Kunjungan Sekolah** (dengan alur persetujuan admin), pembayaran online via **Midtrans Sandbox**, serta penerbitan **E-Ticket** otomatis.
- **Framework:** Laravel (PHP) dengan arsitektur **MVC** murni.
- **Frontend:** Laravel Blade + Tailwind CSS (via Laravel Breeze).
- **Database:** MySQL / MariaDB (Eloquent ORM).
- **Payment Gateway:** `midtrans/midtrans-php` (Mode Sandbox).
- **Dev Tools:** `barryvdh/laravel-debugbar` (untuk audit optimasi $N+1$ Query).
- **Opsional:** `simplesoftwareio/simple-qrcode` untuk QR Code pada e-ticket.

---

## 2. Prinsip Utama Penulisan Kode (Wajib Dipatuhi)
1. **Sederhana & Mudah Dijelaskan:** Kode ini adalah proyek sertifikasi/uji kompetensi individu yang harus dipresentasikan secara teknis. Hindari *over-engineering* (jangan gunakan Repository Pattern berlebihan, CQRS, atau package role pihak ketiga seperti Spatie). Gunakan fitur bawaan Laravel (Middleware, Policy, Form Request, Eloquent).
2. **Bahasa Antarmuka (UI):** Seluruh teks tampilan (label, tombol, notifikasi, pesan validasi error) wajib menggunakan **Bahasa Indonesia** yang jelas dan sopan.
3. **Konsistensi Styling:** Gunakan komponen Blade (`x-app-layout`, `x-admin-layout`, partial/component) dengan styling Tailwind CSS yang konsisten dan responsif.
4. **Keamanan Konfigurasi:** Jangan pernah *hardcode* kredensial Midtrans atau database. Selalu baca dari `config/midtrans.php` yang mengambil nilai dari `.env`, dan pastikan `.env.example` selalu diperbarui tanpa kunci rahasia.

---

## 3. Struktur Database & Relasi (Acuan Migration & Model)
Pastikan schema database mengikuti rancangan berikut:

1. **`users`**: `id` (PK), `name`, `email` (unique), `password`, `phone`, `role` (`admin` | `customer`), timestamps.
2. **`products`**: `id` (PK), `name`, `type` (`general_ticket` | `school_package`), `price` (decimal 12,2), `min_participants` (int, default 1), `description`, `terms`, `is_active` (boolean), timestamps.
3. **`orders`**: `id` (PK), `order_code` (unique), `user_id` (FK -> `users.id`), `product_id` (FK -> `products.id`), `order_type` (`general_ticket` | `school_package`), `visit_date` (date), `quantity` (int), `unit_price` (decimal 12,2), `total_amount` (decimal 12,2), `status` (`pending_approval`, `approved`, `rejected`, `pending_payment`, `paid`, `expired`, `cancelled`), timestamps.
4. **`school_submissions`**: `id` (PK), `order_id` (FK -> `orders.id`, unique), `school_name`, `pic_name`, `pic_phone`, `notes` (nullable), `admin_notes` (nullable), `reviewed_by` (FK -> `users.id`, nullable), `reviewed_at` (timestamp, nullable), timestamps.
5. **`payments`**: `id` (PK), `order_id` (FK -> `orders.id`), `midtrans_transaction_id` (nullable), `snap_token` (nullable), `payment_type` (nullable), `gross_amount` (decimal 12,2), `transaction_status`, `paid_at` (nullable), `raw_response` (json, nullable), timestamps.
6. **`e_tickets`**: `id` (PK), `order_id` (FK -> `orders.id`, unique), `ticket_code` (unique), `qr_payload`, `issued_at` (timestamp), `status` (`valid`, `used`, `cancelled`), timestamps.

### Relasi Eloquent Wajib
- `User` `hasMany` `Order`
- `Product` `hasMany` `Order`
- `Order` `belongsTo` `User`, `belongsTo` `Product`, `hasOne` `SchoolSubmission`, `hasMany` `Payment`, `hasOne` `ETicket`
- `SchoolSubmission` `belongsTo` `Order`, `belongsTo` `User` (sebagai `reviewer` via `reviewed_by`)
- `Payment` `belongsTo` `Order`
- `ETicket` `belongsTo` `Order`

---

## 4. Aturan Bisnis Kritis (Business Logic)

### A. Otorisasi & Hak Akses
- **Guest:** Hanya boleh melihat katalog dan detail produk, serta mengakses halaman Register & Login.
- **Customer:** Boleh memesan tiket umum, mengajukan paket sekolah, membayar, melihat riwayat, detail pesanan, dan e-ticket **hanya untuk miliknya sendiri**.
- **Admin:** Boleh CRUD `products`, meninjau/menyetujui/menolak `school_submissions`, serta memantau semua `orders`, `payments`, dan `e_tickets`.
- **Ownership Check (WAJIB):** Gunakan Laravel Policy (`OrderPolicy`) pada setiap route detail pesanan, pembayaran, dan e-ticket. Jika `customer` mengakses pesanan milik user lain, sistem **wajib** mengembalikan `403 Forbidden`.

### B. Perhitungan Biaya di Server (Server-Side Calculation)
- **DILARANG** mengambil `unit_price` atau `total_amount` dari input form client.
- Selalu ambil harga langsung dari database (`$product->price`), validasi `quantity >= $product->min_participants`, lalu hitung `$totalAmount = $product->price * $quantity` di sisi server sebelum menyimpan ke `orders`.

### C. Dua Alur Pemesanan
1. **Tiket Umum (`general_ticket`):**
   - Setelah validasi & hitung biaya di server -> simpan `orders` dengan status `pending_payment` -> langsung bisa lanjut ke pembayaran Midtrans Snap.
2. **Paket Sekolah (`school_package`):**
   - Pelanggan mengisi data sekolah (`school_name`, `pic_name`, `pic_phone`, `visit_date`, `quantity`, `notes`).
   - Simpan `orders` dengan status `pending_approval` dan simpan detail di `school_submissions`.
   - Pelanggan **tidak boleh** melakukan pembayaran selama status belum `approved` / `pending_payment`.
   - Admin meninjau: jika disetujui -> ubah status order menjadi `approved` (atau `pending_payment`) dan catat `reviewed_by` & `reviewed_at`. Jika ditolak -> ubah status menjadi `rejected` beserta `admin_notes`.

### D. Integrasi Pembayaran Midtrans & Penerbitan E-Ticket
- Gunakan **Midtrans Snap Sandbox**.
- **Verifikasi Server-Side (WAJIB):** Jangan pernah menerbitkan `e_tickets` atau mengubah status order menjadi `paid` hanya berdasarkan callback JavaScript frontend (`onSuccess`).
- Sediakan dua mekanisme verifikasi server yang aman:
  1. **Webhook / Notification Endpoint** (dikecualikan dari CSRF) yang memvalidasi `signature_key` (`hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey)`).
  2. **Endpoint Cek Status Server-Side** (`\Midtrans\Transaction::status($orderCode)`) agar pengujian di lingkungan lokal (tanpa ngrok) tetap memverifikasi status pembayaran langsung ke API Midtrans dari server Laravel sebelum menerbitkan e-ticket.
- **Penerbitan E-Ticket:** Hanya dibuat otomatis oleh server (idempoten, menggunakan `firstOrCreate`) ketika status transaksi Midtrans terverifikasi `settlement` atau `capture` (fraud status `accept`).

---

## 5. Optimasi Performa ($N+1$ Query)
- Setiap halaman yang menampilkan daftar data berelasi (seperti Riwayat Pesanan Pelanggan, Daftar Pesanan Admin, Daftar Pengajuan Sekolah) **wajib** menggunakan Eager Loading (`with(...)`), contoh:
  ```php
  Order::with(['user', 'product', 'schoolSubmission', 'eTicket'])->latest()->paginate(10);
  ```
- Hindari memanggil relasi di dalam loop Blade tanpa eager loading di Controller.

---

## 6. Standar Validasi & Seeder
- Gunakan **Form Request** terpisah (`StoreGeneralOrderRequest`, `StoreSchoolOrderRequest`, `StoreProductRequest`, dll.) dengan pesan validasi dalam Bahasa Indonesia.
- Buat `DatabaseSeeder` yang mengisi:
  - 1 akun **Admin** (misal: `admin@nicepark.test` / `password`)
  - 2 akun **Pelanggan** (misal: `budi@nicepark.test` & `siti@nicepark.test` / `password`, untuk memudahkan uji coba *ownership authorization*)
  - Minimal 2 **Tiket Umum** (Weekday & Weekend) dan 2 **Paket Sekolah** (TK/SD & SMP/SMA).

---

## 7. Checklist Verifikasi Agen Sebelum Menyelesaikan Tugas
Sebelum menyatakan sebuah fitur selesai, agen wajib memastikan:
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error.
- [ ] Tidak ada error pada route (`php artisan route:list`).
- [ ] Validasi form menampilkan pesan error yang jelas di Blade.
- [ ] Akses silang antar pelanggan (Customer A mengakses order/e-ticket Customer B) diblokir dengan `403 Forbidden`.
- [ ] Akses Customer ke halaman `/admin/*` diblokir dengan `403 Forbidden`.
- [ ] Query pada halaman list sudah menggunakan `with(...)` (tidak ada $N+1$ query).
- [ ] `.env.example` dan `README.md` tetap sinkron dengan konfigurasi terbaru.

## 8.Referensi website
https://www.ancol.com/unit-rekreasi/dufan-ancol--2
https://tamansafari.com/id/
https://jungleland.id/

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
