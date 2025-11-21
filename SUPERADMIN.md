# Super Admin Role

## Overview

Super Admin adalah peran dengan akses tertinggi dalam sistem. Perbedaan utama antara Admin dan Super Admin:

1. **Super Admin** tidak dapat diedit atau dihapus melalui UI aplikasi, hanya dapat dikelola langsung melalui database.
2. **Super Admin** memiliki semua akses yang dimiliki Admin.
3. **Super Admin** memiliki akses ke fitur khusus yang memerlukan kontrol tingkat tinggi.

## Keamanan

Peran Super Admin didesain agar:

1. Tidak dapat diedit/dihapus melalui interface, mencegah pengguna tidak sah mengubah atau menghapus akun Super Admin.
2. Hanya dapat dibuat melalui database, memberikan lapisan keamanan tambahan untuk mencegah pembuatan Super Admin yang tidak sah.
3. Password Super Admin tidak dapat diubah melalui UI, memerlukan akses database langsung.

## Membuat Super Admin

Super Admin pertama otomatis dibuat saat menjalankan migrasi aplikasi. Untuk menambahkan Super Admin lainnya, gunakan cara berikut:

### Melalui Database

```sql
INSERT INTO users (username, email, full_name, role, is_active, password, created_at, updated_at) 
VALUES (
    'superadmin2',
    'superadmin2@example.com',
    'Super Admin Kedua',
    'superadmin',
    1,
    -- Password hash harus dihasilkan dengan Hash::make() di Laravel
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',  -- password: password
    NOW(),
    NOW()
);
```

### Melalui PHP Artisan Tinker

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'username' => 'superadmin2',
    'email' => 'superadmin2@example.com',
    'full_name' => 'Super Admin Kedua',
    'role' => User::ROLE_SUPERADMIN,
    'is_active' => true,
    'password' => Hash::make('password-kuat'),
]);
```

## Reset Password Super Admin

Untuk mengubah password Super Admin:

### Melalui Database

```sql
UPDATE users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'  -- password: password
WHERE username = 'superadmin';
```

### Melalui PHP Artisan Tinker

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('username', 'superadmin')->first();
$user->password = Hash::make('password-baru-yang-kuat');
$user->save();
```

## Catatan Keamanan

1. Ganti password default 'superadmin123' segera setelah instalasi.
2. Batasi akses ke database hanya untuk personel yang berwenang.
3. Pastikan untuk menggunakan password yang kuat untuk akun Super Admin.
4. Catat dan pantau semua aktivitas Super Admin sebagai praktik keamanan terbaik. 