# Dokumentasi Sistem Manajemen Sepatu

## Penjelasan JavaScript

### Mode Gelap/Terang

Pengguna dapat mengganti tampilan website ke mode gelap atau terang sesuai keinginan. Pilihan tema ini akan disimpan di localStorage, sehingga saat pengguna membuka kembali aplikasi, tema yang dipilih sebelumnya akan tetap aktif.

### Wishlist

Fitur wishlist memungkinkan pengguna menambah produk favorit ke dalam daftar keinginan. Daftar wishlist dapat dilihat, dan pengguna juga bisa menghapus seluruh isi wishlist jika diinginkan. Data wishlist disimpan di sessionStorage, sehingga tetap tersimpan selama browser belum ditutup.

### Tombol Beli

Setiap produk memiliki tombol beli yang dapat digunakan untuk melakukan pembelian. Saat tombol ditekan, stok produk akan otomatis berkurang satu. Jika stok sudah habis, tombol beli akan dinonaktifkan dan diganti dengan keterangan "Habis". Selain itu, pengguna akan mendapatkan notifikasi setiap kali berhasil membeli produk atau saat stok sudah tidak tersedia.

---

## Penjelasan Kode PHP

### 1. File index.php (Halaman Utama)

Pada file index.php, langkah pertama yang dilakukan adalah memulai session dengan perintah `session_start()`. Fungsi ini sangat penting karena digunakan untuk mengelola data pengguna yang sedang aktif dalam sistem.

Pada bagian navbar, terdapat pengecekan kondisi menggunakan sintaks `<?php if (isset($_SESSION['username'])): ?>`. Kode ini bertujuan untuk mengecek apakah variabel session dengan nama `username` sudah ada atau belum. maka sistem akan menampilkan nama pengguna beserta tombol logout. Sebaliknya, jika session belum ada, maka yang ditampilkan adalah tombol login.

Penggunaan fungsi `htmlspecialchars()` pada `<?= htmlspecialchars($_SESSION['username']); ?>` Fungsi ini berfungsi untuk mencegah serangan XSS (Cross-Site Scripting) dengan mengkonversi karakter-karakter khusus menjadi entitas HTML yang aman.

### 2. File login.php (Halaman Login)

File login.php merupakan halaman yang menampilkan form login. Pada bagian awal file, dilakukan pengecekan session dengan kode:

```php
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
```

Kode di atas bertujuan untuk melakukan redirect ke halaman utama jika pengguna sudah login sebelumnya. Hal ini penting agar pengguna yang sudah terautentikasi tidak perlu login ulang.

Selain itu, terdapat fitur "Remember Me" yang memanfaatkan Cookie. Kode `$saved_username = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';` digunakan untuk mengambil username yang tersimpan di cookie (jika ada). Nilai ini kemudian ditampilkan pada input field username menggunakan `value="<?= htmlspecialchars($saved_username); ?>"`, sehingga pengguna tidak perlu mengetik ulang username-nya.

Form login menggunakan method POST dan action mengarah ke file controller/proses_login.php yang akan memproses data login.

### 3. File proses_login.php (Proses Autentikasi)

File controller/proses_login.php merupakan controller yang bertugas memproses data login dari form. Berikut penjelasan alur kerjanya:

#### a. Validasi Request Method

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
```

Kode ini memastikan bahwa file hanya dapat diakses melalui method POST, bukan GET. Hal ini merupakan praktik keamanan dasar dalam pemrograman web.

#### b. Pengambilan Data Input

```php
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$remember = isset($_POST['remember']);
```

Data dari form diambil menggunakan superglobal `$_POST`. Fungsi `trim()` digunakan untuk menghilangkan spasi di awal dan akhir input. Operator null coalescing (`??`) digunakan sebagai fallback jika data tidak tersedia.

#### c. Validasi Kredensial

```php
$valid_username = 'admin';
$valid_password = 'admin123';

if ($username === $valid_username && $password === $valid_password) {
```

Sistem melakukan pencocokan username dan password dengan kredensial yang sudah ditentukan. Jika cocok, session akan dibuat dan pengguna diarahkan ke halaman utama.

#### d. Implementasi Remember Me dengan Cookie

```php
if ($remember) {
    setcookie('remember_user', $username, time() + (30 * 24 * 60 * 60), '/');
} else {
    setcookie('remember_user', '', time() - 3600, '/');
}
```

Jika checkbox "Remember Me" dicentang, cookie akan dibuat dengan masa aktif 30 hari (`30 * 24 * 60 * 60` detik). Jika tidak dicentang, cookie akan dihapus dengan cara mengeset waktu kadaluwarsa ke waktu lampau.

### 4. File logout.php (Proses Logout)

File controller/logout.php bertanggung jawab untuk mengakhiri sesi pengguna. Proses logout dilakukan dalam beberapa tahap:

#### a. Mengosongkan Array Session

```php
$_SESSION = array();
```

Seluruh data session dihapus dengan mengubah `$_SESSION` menjadi array kosong.

#### b. Menghapus Cookie Session

```php
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, ...);
}
```

Kode ini mengecek apakah session menggunakan cookies. Jika iya, cookie session akan dihapus dengan mengeset waktu kadaluwarsa ke waktu lampau. Fungsi `session_get_cookie_params()` digunakan untuk mendapatkan parameter cookie session yang sedang aktif.

#### c. Menghancurkan Session

```php
session_destroy();
```

Fungsi `session_destroy()` dipanggil untuk menghancurkan seluruh data session di server.

---
