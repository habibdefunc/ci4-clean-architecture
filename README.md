# CodeIgniter 4 Clean Architecture Template

Template starter project backend CodeIgniter 4 menggunakan pola **Clean Architecture (`Controller → Service → Model`)** dengan pemisahan layer yang tegas, ringan, idiomatik CI4, siap pakai untuk **MySQL** maupun **PostgreSQL**, serta dilengkapi built-in **Structured JSON Logger** (`X-Request-Id` & *auto-redaction*).

## Architecture

![CodeIgniter 4 Clean Architecture](ci4_clean_architecture.png)

### Alur Arsitektur (1–8)

- **Config & DI (`app/Config`)** — Inisialisasi routing, filter, database, structured JSON logger (`Config\Logger` / `App\Log`), registrasi validation rules (`Config\Validation`), dan Dependency Injection lewat `Config\Services`.
1. **Client / Upstream → Filter & Routes** — Request masuk melalui `app/Config/Routes.php` dan middleware di `app/Filters` (`RequestIdFilter` untuk `X-Request-Id`, Auth/JWT, CORS, rate limit).
2. **Filter & Routes → Controller** — Controller (`app/Controllers`) mem-parsing request, memvalidasi input melalui `app/Validation` (`$this->validateData()`), dan mengembalikan response JSON lewat `BaseApiController`.
3. **Controller → Exceptions** — Controller menangkap domain exception melalui `handleException()` dan memetakannya ke HTTP status code JSON.
4. **Controller → Service** — Controller memanggil layer Service (`app/Services`) yang di-inject dari `Config\Services`.
5. **Service → Exceptions** — Service melempar domain exception saat aturan bisnis gagal (tanpa mengembalikan HTTP response langsung).
6. **Service → Model** — Service menjalankan *business logic* dan transaksi DB, lalu memanggil Model (`app/Models`).
7. **Model → Database** — Model mengeksekusi query ke database (**MySQL** / **PostgreSQL**).
8. **Service → External Service *(Opsional)*** — Komunikasi keluar ke API pihak ketiga atau email melalui HTTP Client / Mailer CI4.

### Mapping Domain Exceptions

| Exception Class | HTTP Status | Penggunaan |
| :--- | :---: | :--- |
| `BadRequestException` | `400` | Validasi bisnis gagal / payload tidak valid |
| `UnauthorizedException` | `401` | Belum terautentikasi / token tidak valid |
| `ForbiddenException` | `403` | Tidak memiliki hak akses |
| `NotFoundException` | `404` | Resource tidak ditemukan |
| `ConflictException` | `409` | Duplikasi data / konflik state |
| `AppException` | `500` | Base exception / error internal |

---

## Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| **Language** | PHP 8.2+ |
| **Framework** | [CodeIgniter 4](https://codeigniter.com/) (`codeigniter4/appstarter` v4.7+) |
| **Database** | MySQL (`MySQLi`) & PostgreSQL (`Postgre`) |
| **Logger** | Built-in Structured JSON Logger (`App\Log\AppLogger`, `X-Request-Id`, auto-redaction) |
| **Dependency Injection** | Built-in `Config\Services` |
| **API Spec** | OpenAPI 3.0 (`api/api-spec.json`) |
| **Testing** | [PHPUnit 10](https://phpunit.de/) + `FeatureTestTrait` |

---

## Folder Structure

```text
ci4-clean-architecture/
├── api/                          # Spesifikasi OpenAPI 3.0 (api-spec.json)
├── app/
│   ├── Config/                   # Routes, Services (DI), Validation, Filters, Database
│   ├── Controllers/              # Thin HTTP controllers (BaseApiController, HealthController, ExampleController)
│   ├── Database/
│   │   ├── Migrations/           # Migrasi database
│   │   └── Seeds/                # Database seeders
│   ├── Exceptions/               # Domain exceptions (400–500)
│   ├── Filters/                  # HTTP middleware (RequestIdFilter, Auth, CORS)
│   ├── Log/                      # Built-in structured JSON logger (AppLogger, StructuredJsonHandler, LogContext)
│   ├── Models/                   # Data access layer
│   ├── Services/                 # Business logic & transaksi DB
│   └── Validation/               # Request validation rules & custom rules
├── public/                       # Front controller (index.php)
├── tests/feature/                # Feature / integration tests
├── writable/                     # Runtime cache, logs, sessions (ignored)
├── .env                          # Environment lokal (ignored)
├── .env.example                  # Template variabel environment
├── .gitignore
├── ci4_clean_architecture.png
├── composer.json
└── README.md
```

---

## Getting Started

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/habibdefunc/ci4-clean-architecture.git nama-project-baru
cd nama-project-baru
composer install
```

### 2. Konfigurasi Environment (`.env`)

```bash
# macOS / Linux / Git Bash
cp .env.example .env

# Windows PowerShell
Copy-Item .env.example .env
```

Lalu isi variabel `APP_NAME`, `app.baseURL`, konfigurasi logger (`logger.driver`: `file` atau `stderr`, `logger.retentionDays`), dan koneksi database (`MySQLi` atau `Postgre`) di `.env` sesuai environment lokal Anda.

### 3. Database Migration

```bash
php spark make:migration NamaMigrasi
php spark migrate
php spark migrate:rollback
```

### 4. Jalankan Server

```bash
php spark serve
```

Buka **`http://localhost:8080`** untuk mengecek status server:

```json
{
  "data": {
    "status": "ok",
    "message": "Server is running and API connected successfully",
    "app": "ci4-clean-architecture",
    "database": "connected"
  }
}
```

### 5. Jalankan Test

```bash
php spark routes
vendor/bin/phpunit tests/feature   # Windows: vendor\bin\phpunit tests/feature
vendor/bin/phpunit
```

---

## Cara Mengembangkan Fitur Baru

1. Buat migrasi di `app/Database/Migrations/` (`php spark make:migration <Nama>`).
2. Tambah Model di `app/Models/`.
3. Tambah Validation rules (dan custom rules jika perlu) di `app/Validation/`, lalu daftarkan di `app/Config/Validation.php`.
4. Tambah Service di `app/Services/` dan daftarkan di `app/Config/Services.php`.
5. Tambah Controller di `app/Controllers/` (extend `BaseApiController`) dan validasi input lewat `$this->validateData()`.
6. Daftarkan route `/api/...` di `app/Config/Routes.php` dan update `api/api-spec.json`.
7. Tambah feature test di `tests/feature/` lalu jalankan `vendor/bin/phpunit tests/feature`.
