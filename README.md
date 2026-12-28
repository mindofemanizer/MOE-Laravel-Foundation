# MOE Laravel Foundation

Meta-package fondasi ekosistem **MOE** yang menggabungkan `Core`, `Settings`, `Profiles`, dan `Auth` dalam satu instalasi, ditambah middleware dan trait umum untuk aplikasi Laravel.

## Persyaratan

- PHP `^8.3`
- Laravel `11` / `12` / `13` (`illuminate/*`)

## Instalasi

Tambahkan repository VCS di `composer.json` aplikasi kamu (beserta repo dependensi yang diperlukan jika tidak memakai Packagist):

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/mindofemanizer/MOE-Laravel-Foundation.git" },
        { "type": "vcs", "url": "https://github.com/mindofemanizer/MOE-Laravel-Core.git" },
        { "type": "vcs", "url": "https://github.com/mindofemanizer/MOE-Laravel-Settings.git" },
        { "type": "vcs", "url": "https://github.com/mindofemanizer/MOE-Laravel-Profiles.git" },
        { "type": "vcs", "url": "https://github.com/mindofemanizer/MOE-Laravel-Auth.git" }
    ]
}
```

Install package lalu publish konfigurasi:

```bash
composer require moe/laravel-foundation:^1.0
php artisan vendor:publish --provider="Moe\Foundation\MoeFoundationServiceProvider" --tag=moe-foundation-config
```

> Package ini tidak memiliki migrasi sendiri — jalankan migrasi dari package yang dibundel (`Settings`, `Profiles`, dan `Auth`).

## Yang Termasuk

| Komponen | Keterangan |
|---|---|
| Bundel dependensi | `moe/laravel-core`, `moe/laravel-settings`, `moe/laravel-profiles`, `moe/laravel-auth` |
| `SetLocale` (middleware) | Mengatur bahasa/locale aplikasi dari pengaturan atau request |
| `MaintenanceMode` (middleware) | Pengaturan mode pemeliharaan kustom |
| `HasAccount` (trait) | Relasi akun umum untuk model aplikasi |

## Cara Pakai

Daftarkan middleware di `bootstrap/app.php`:

```php
use Moe\Foundation\Http\Middleware\SetLocale;

->withMiddleware(function (Middleware $middleware) {
    $middleware->append(SetLocale::class);
})
```

Gunakan trait `HasAccount` pada model yang membutuhkan relasi akun:

```php
use Moe\Foundation\Traits\HasAccount;

class Customer extends Model
{
    use HasAccount;
}
```

## Pengujian & Analisis Statis

```bash
composer test
composer analyse
```

## Lisensi

MIT — dibuat oleh **MindOfEmanizer**.
