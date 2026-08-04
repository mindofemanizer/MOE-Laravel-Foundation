# MOE-Laravel-Foundation

Meta-package fondasi ekosistem MOE: menggabungkan Core, Settings, Profiles, dan Auth dalam satu dependensi, plus middleware dan trait umum aplikasi.

## Instalasi

```bash
composer require moe/laravel-foundation:dev-main-main
```

Publish config:

```bash
php artisan vendor:publish --provider="Moe\Foundation\MoeFoundationServiceProvider" --tag=moe-foundation-config
```

Package ini tidak memiliki migrasi sendiri â€” jalankan migrasi dari package yang dibundel (Settings, Profiles, Auth).

## Yang Termasuk

| Komponen | Keterangan |
|---|---|
| Bundel dependensi | `moe/laravel-core`, `moe/laravel-settings`, `moe/laravel-profiles`, `moe/laravel-auth` |
| `SetLocale` (middleware) | Mengatur locale aplikasi dari pengaturan/request |
| `MaintenanceMode` (middleware) | Mode pemeliharaan kustom |
| `HasAccount` (trait) | Relasi akun umum untuk model |

## Penggunaan

Daftarkan middleware di bootstrap aplikasi:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Moe\Foundation\Http\Middleware\SetLocale::class);
})
```

Gunakan trait pada model yang membutuhkan relasi akun:

```php
use Moe\Foundation\Traits\HasAccount;

class Customer extends Model
{
    use HasAccount;
}
```

## Dependensi

- PHP `^8.2`, Illuminate `^11.0 | ^12.0 | ^13.0`
- `moe/laravel-core`, `moe/laravel-settings`, `moe/laravel-profiles`, `moe/laravel-auth`
