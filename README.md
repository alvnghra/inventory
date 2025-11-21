<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Change Logs

## [1.0.7] - 2024-06-02

### Changed
- Menghapus tampilan avatar/inisial di kolom "Dibuat Oleh" pada halaman Withdraw List
- Mengubah penggunaan username menjadi full_name di seluruh tampilan terkait Withdraw
- Mengubah tampilan "Disetujui Oleh" di Withdraw Show untuk menampilkan full_name
- Mengubah tampilan "Disetujui/Ditolak Oleh" di Riwayat Persetujuan untuk menampilkan full_name
- Mengubah tampilan "Disetujui Oleh" di Depo Show untuk menggunakan full_name
- Mengubah tampilan "Diproses Oleh" di Transactions Show untuk menggunakan full_name

### Fixed
- Memperbaiki konsistensi tampilan informasi pengguna di seluruh aplikasi
- Meningkatkan keterbacaan dengan menampilkan nama lengkap daripada username

  
## [1.0.6] - 2024-02-07

### Fixed
- SOME BUG
- FIXED SECURITY
- FIXED CONSOLE ERROR

### CHABGED
- REWRITE JS
- OPTIMISASI JQUERY
- OPTIMISASI JS



## [1.0.5] - 2024-02-07

### Fixed
- FIX SOME QUARY ISSUE
- UPDATED SOME FUNGCTION
- UPDATED DATA HANDLING

### CHANGED
- IMPROVE DISCORD WEBHOOK
- ADDING LINK/URL PHOTO TO WITHDRAW DETAILS AND HISTORY
  

## [1.0.4] - 2024-02-07

### Added
- Added search functionality for "Dibuat Oleh" (Created By) in transaction history
- Added new filter badge for "Dibuat Oleh" filter
- Added search by both username and full name for transaction creators

### Fixed
- Fixed transaction history filter layout for better visibility and organization
- Fixed pagination with filters by adding withQueryString() to maintain filter state
- Fixed transaction type filter to use correct field names

### Changed
- Reorganized filter form layout to use consistent column widths (col-md-3)
- Improved filter form visual consistency with standardized spacing
- Updated transaction query to include creator name search functionality

### Security
- Maintained data integrity by adding proper database query constraints
- Added input sanitization for creator name search 

V.1.0.3
```
- SMALL FIXES
- ADDING SEARCH FOR NAME
- FIXING SOME CSS
```

V.1.0.2

```
- CHANGE DATABASE STRUCTURE
- ADDING CODE TO EACH ITEMS
- ADDIN STRIKE
- SEPRATE DISCORD WEBHOOK FOR DEPO AND WITHDRAW
- ALOT MORE FIXES BUG
```

v1.01
```
- FIXED PERSETUJUAN TRANSAKSI DESETUJUI OLEH
- CHANGED SOME VIEW FOR WITHDRAW
- ADDING SUPERADMIN ROLES
- MAKE BETTER DATA HANDLING FOR MULTIPLE ITEMS DEPO 
```

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Sistem Inventory dengan Livewire

Proyek ini menggunakan Laravel dengan Livewire untuk membuat aplikasi inventory yang interaktif dan responsif.

## Tentang Livewire

Livewire adalah framework untuk membangun antarmuka yang dinamis di Laravel dengan penulisan kode JavaScript minimal. Dalam proyek ini, Livewire digunakan untuk:

1. **Pencarian Real-time**: Livewire memungkinkan pencarian data tanpa perlu me-refresh halaman.
2. **Pengurutan dan Filter**: Filter dan pengurutan data dilakukan secara instan.
3. **Paginasi**: Paginasi yang mulus tanpa refresh halaman penuh.
4. **Form Validasi**: Validasi formulir secara real-time.

## Komponen Livewire dalam Aplikasi

Aplikasi ini menggunakan beberapa komponen Livewire utama:

1. **ItemList**: Menampilkan daftar barang dengan fitur pencarian, filter, dan pagination.
2. **DepoList**: Menampilkan daftar deposit barang dengan filter berdasarkan status.
3. **WithdrawList**: Menampilkan daftar penarikan barang dengan filter berdasarkan status.

## Cara Menggunakan Komponen Livewire

### Instalasi dan Konfigurasi

Livewire sudah diinstal dalam proyek ini. Konfigurasi dasar dan skrip yang diperlukan sudah ditambahkan ke layout aplikasi utama.

### Membuat Komponen Baru

Untuk membuat komponen Livewire baru, jalankan perintah:

```bash
php artisan make:livewire NamaFolder/NamaKomponen
```

Perintah ini akan membuat dua file:
- Class komponen di `app/Livewire/NamaFolder/NamaKomponen.php`
- View komponen di `resources/views/livewire/nama-folder/nama-komponen.blade.php`

### Contoh Penggunaan Component ItemList

Untuk menggunakan komponen ItemList di halaman Anda:

```php
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Daftar Item</h1>
        @livewire('items.item-list')
    </div>
@endsection
```

### Testing Komponen Livewire

Pengujian komponen Livewire dilakukan dengan TestCase khusus. Contoh untuk ItemList:

```php
use App\Livewire\Items\ItemList;
use Livewire\Livewire;

// Test render
Livewire::test(ItemList::class)
    ->assertStatus(200);

// Test pencarian
Livewire::test(ItemList::class)
    ->set('search', 'term')
    ->assertSee('Result')
    ->assertDontSee('Hidden');
```

## Fitur yang Diimplementasikan dengan Livewire

1. **Pencarian Real-time**:
   - Ketika pengguna mengetik di kotak pencarian, hasil ditampilkan secara instan.
   - Menggunakan `wire:model.live.debounce.300ms="search"` untuk menghindari terlalu banyak permintaan.

2. **Filtering Data**:
   - Filter data berdasarkan status (semua, low stock, aktif).
   - Filter bisa digabungkan dengan pencarian.

3. **Pagination**:
   - Navigasi halaman tanpa refresh.
   - Menyimpan state pencarian dan filter ketika berpindah halaman.

4. **Notifikasi**:
   - Flash messages untuk konfirmasi operasi CRUD.
   - Indikator loading saat permintaan sedang diproses.

## Keuntungan Menggunakan Livewire

1. **Pengembangan Lebih Cepat**: Tidak perlu menulis JavaScript terpisah.
2. **UI yang Responsif**: Interaksi pengguna yang lancar tanpa refresh halaman.
3. **Integrasi dengan Laravel**: Menggunakan fitur Laravel secara langsung.
4. **Validasi Real-time**: Umpan balik instan untuk input pengguna.
5. **SEO-friendly**: Konten utama dirender di server.

## Contoh Kode Livewire

### State Management

```php
// Di class komponen
public $search = '';
public $filter = '';
public $perPage = 10;

protected $queryString = [
    'search' => ['except' => ''],
    'filter' => ['except' => ''],
    'perPage' => ['except' => 10],
];
```

### Event Listeners

```php
// Di class komponen
protected $listeners = [
    'itemDeleted' => '$refresh',
    'itemCreated' => '$refresh'
];
```

### Methods

```php
// Di class komponen
public function resetFilters()
{
    $this->reset(['search', 'filter']);
}

public function deleteItem($itemId)
{
    // Logika delete
    $this->emit('itemDeleted');
}
```

## Kesimpulan

Implementasi Livewire dalam sistem inventory ini membuat aplikasi lebih interaktif dan user-friendly, sambil menjaga kompleksitas pengembangan tetap rendah. Pengembang dapat fokus pada logika bisnis tanpa perlu menulis banyak kode JavaScript.
