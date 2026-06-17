# 🔐 SmartLock PHP SDK

SDK resmi untuk menghubungkan sistem Anda dengan perangkat **SmartLock ESP32**.  
Cocok untuk developer PHP yang ingin mengintegrasikan SmartLock ke aplikasi mereka.

---

## 📋 Daftar Isi

- [Apa Itu SDK Ini?](#apa-itu-sdk-ini)
- [Yang Dibutuhkan](#yang-dibutuhkan)
- [Cara Setup](#cara-setup)
- [Cara Pakai](#cara-pakai)
- [API Reference](#api-reference)
- [Contoh Integrasi](#contoh-integrasi)
- [Error & Troubleshooting](#error--troubleshooting)

---

## Apa Itu SDK Ini?

SDK ini adalah **jembatan** antara sistem/aplikasi PHP Anda dengan perangkat SmartLock yang terpasang di pintu.

```
Aplikasi PHP Anda  →  SDK ini  →  SmartLock ESP32  →  Pintu Terbuka
```

Tanpa SDK ini, Anda harus membuat kode HTTP request sendiri. Dengan SDK ini, cukup 3 baris kode untuk membuka pintu.

---

## Yang Dibutuhkan

Sebelum mulai, pastikan Anda sudah punya:

| Item | Keterangan |
|------|------------|
| **IP Address** | IP perangkat SmartLock (contoh: `10.8.0.100`) |
| **API Key** | Kunci keamanan perangkat (contoh: `sl-a3f8b2c1...`) |
| **PHP 7.4+** | Versi PHP minimal di server Anda |
| **PHP cURL** | Extension cURL aktif (biasanya sudah aktif default) |
| **Koneksi Jaringan** | Server Anda harus bisa ping ke IP SmartLock |

> 💡 IP Address dan API Key diberikan oleh teknisi saat pemasangan hardware. Cek catatan serah terima Anda.

---

## Cara Setup

### Langkah 1 — Copy folder SDK ke project Anda

Download folder ini, lalu copy ke dalam project Anda:

```
project-anda/
├── smartlock-integration/       ← copy folder ini
│   ├── smartlock-config.php
│   ├── smartlock.php
│   └── README.md
├── index.php
└── ...
```

### Langkah 2 — Isi konfigurasi

Buka file `smartlock-integration/smartlock-config.php`, ganti sesuai data perangkat Anda:

```php
define('SMARTLOCK_IP',      '10.8.0.100');               // ← ganti dengan IP SmartLock Anda
define('SMARTLOCK_API_KEY', 'sl-a3f8b2c1d4e5f6a7b8c9');  // ← ganti dengan API Key Anda
define('SMARTLOCK_TIMEOUT', 5);                           // timeout dalam detik, biarkan default
```

### Langkah 3 — Selesai! Coba test koneksi

Buat file `test.php` di root project Anda:

```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
$info = $lock->info();

if ($info && $info['http_code'] === 200) {
    echo "✅ Perangkat online! Device ID: " . $info['device_id'];
} else {
    echo "❌ Perangkat tidak merespons. Cek koneksi jaringan.";
}
```

Jalankan lewat browser atau terminal:
```bash
php test.php
```

---

## Cara Pakai

### Buka Pintu

```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock   = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
$result = $lock->unlock();

if ($result['success']) {
    echo "✅ Pintu berhasil dibuka!";
} else {
    echo "❌ Gagal: " . $result['message'];
}
```

### Cek Status Pintu

```php
$lock   = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
$status = $lock->status();

echo "Kondisi pintu : " . $status['door_sensor'];   // open / closed
echo "Status kunci  : " . $status['lock_command'];  // locked / unlocked
```

### Lihat Info Perangkat

```php
$lock = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
$info = $lock->info();

echo "Device ID  : " . $info['device_id'];
echo "Firmware   : " . $info['firmware_version'];
echo "Koneksi    : " . $info['connection_type'];    // LAN / WiFi / AP Mode
echo "IP Address : " . $info['ip_address'];
echo "Uptime     : " . $info['uptime_seconds'] . " detik";
```

---

## API Reference

### `new SmartLock($ip, $apiKey)`

Membuat koneksi ke perangkat SmartLock.

```php
$lock = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
```

---

### `unlock()`

Membuka pintu selama **3 detik**, lalu otomatis terkunci kembali.

```php
$result = $lock->unlock();
```

| Field | Tipe | Keterangan |
|-------|------|------------|
| `success` | boolean | `true` jika berhasil |
| `message` | string | Pesan dari perangkat |
| `http_code` | int | HTTP status code |

**Kemungkinan response:**

```json
// Berhasil
{"success": true, "message": "Door Unlocked", "http_code": 200}

// Pintu sedang dalam proses membuka (tunggu 3 detik)
{"success": false, "message": "Already unlocking", "http_code": 409}

// API Key salah
{"success": false, "message": "Unauthorized - Invalid API Key", "http_code": 401}

// Perangkat tidak merespons
{"success": false, "error": "...", "http_code": 0}
```

---

### `status()`

Mengambil kondisi pintu saat ini.

```php
$status = $lock->status();
```

| Field | Nilai | Keterangan |
|-------|-------|------------|
| `door_sensor` | `"open"` / `"closed"` | Kondisi fisik pintu (dari sensor) |
| `lock_command` | `"locked"` / `"unlocked"` | Status relay kunci |
| `http_code` | int | HTTP status code |

```json
{"door_sensor": "closed", "lock_command": "locked", "http_code": 200}
```

---

### `info()`

Mengambil informasi lengkap perangkat. Cocok untuk halaman monitoring/dashboard.

```php
$info = $lock->info();
```

| Field | Keterangan |
|-------|------------|
| `device_id` | ID unik perangkat (contoh: `SL-DEADBEEF0001`) |
| `firmware_version` | Versi firmware terpasang |
| `uptime_seconds` | Sudah menyala berapa detik |
| `connection_type` | Jenis koneksi: `LAN`, `WiFi`, atau `AP Mode` |
| `ip_address` | IP aktif perangkat |
| `gateway` | Gateway jaringan |
| `door_sensor` | Kondisi fisik pintu |
| `lock_command` | Status kunci |
| `http_code` | HTTP status code |

```json
{
  "device_id": "SL-DEADBEEF0001",
  "firmware_version": "2.0.0",
  "uptime_seconds": 3600,
  "connection_type": "LAN",
  "ip_address": "10.8.0.100",
  "gateway": "10.8.0.1",
  "door_sensor": "closed",
  "lock_command": "locked",
  "http_code": 200
}
```

---

## Contoh Integrasi

### Plain PHP — Tombol Buka Pintu

```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

// Validasi: hanya user yang login yang boleh buka pintu
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit(json_encode(['error' => 'Silakan login terlebih dahulu']));
}

$lock   = new SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
$result = $lock->unlock();

header('Content-Type: application/json');
echo json_encode($result);
```

---

### Laravel — Controller

```php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

require_once base_path('smartlock-integration/smartlock-config.php');
require_once base_path('smartlock-integration/smartlock.php');

class PintuController extends Controller
{
    public function buka(Request $request)
    {
        // Cek izin user
        if (!auth()->user()->can('buka-pintu')) {
            return response()->json(['error' => 'Tidak ada akses'], 403);
        }

        $lock   = new \SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
        $result = $lock->unlock();

        // Simpan log ke database (opsional)
        \DB::table('log_akses')->insert([
            'user_id'    => auth()->id(),
            'status'     => $result['success'] ? 'berhasil' : 'gagal',
            'created_at' => now(),
        ]);

        return response()->json($result);
    }

    public function status()
    {
        $lock = new \SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
        return response()->json($lock->status());
    }

    public function info()
    {
        $lock = new \SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
        return response()->json($lock->info());
    }
}
```

---

### CodeIgniter 4 — Controller

```php
<?php
namespace App\Controllers;

require_once ROOTPATH . 'smartlock-integration/smartlock-config.php';
require_once ROOTPATH . 'smartlock-integration/smartlock.php';

class PintuController extends BaseController
{
    public function buka()
    {
        $lock   = new \SmartLock(SMARTLOCK_IP, SMARTLOCK_API_KEY);
        $result = $lock->unlock();

        return $this->response->setJSON($result);
    }
}
```

---

### Testing Manual via cURL (Terminal)

Tidak punya aplikasi PHP? Bisa test langsung dari terminal:

```bash
# Buka pintu
curl -X POST http://10.8.0.100/unlock \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9"

# Cek status pintu
curl http://10.8.0.100/status \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9"

# Info perangkat
curl http://10.8.0.100/info \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9"
```

---

## Error & Troubleshooting

### Tabel Error

| HTTP Code | Artinya | Solusi |
|-----------|---------|--------|
| `200` | ✅ Berhasil | — |
| `401` | API Key salah atau tidak dikirim | Cek API Key di `smartlock-config.php`, pastikan sama persis dengan yang di perangkat |
| `409` | Pintu sedang dalam proses membuka | Tunggu 3 detik, coba lagi |
| `0` | Perangkat tidak merespons | Cek koneksi jaringan, cek apakah IP benar, coba `ping 10.8.0.100` dari server |

---

### Perangkat tidak merespons (`http_code: 0`)

**Langkah diagnosis:**
1. Cek kabel LAN perangkat tidak lepas
2. Dari server/komputer Anda, coba: `ping 10.8.0.100`
3. Pastikan server Anda dan perangkat SmartLock berada di jaringan yang sama (atau terhubung via VPN)
4. Cek power supply perangkat

---

### Error 401 Unauthorized

**Penyebab paling umum:**
- API Key di `smartlock-config.php` tidak sama dengan yang tersimpan di perangkat
- Ada spasi/karakter tersembunyi di API Key

**Cara cek:**
1. Buka halaman config perangkat: `http://10.8.0.100` → Login → Tab **Security**
2. Bandingkan API Key yang tertera dengan yang ada di `smartlock-config.php`
3. Copy-paste ulang dengan teliti, pastikan tidak ada spasi di awal/akhir

---

### Cek apakah PHP cURL aktif

```php
<?php
if (function_exists('curl_init')) {
    echo "✅ cURL aktif";
} else {
    echo "❌ cURL tidak aktif — aktifkan di php.ini: extension=curl";
}
```

---

## Keamanan

> ⚠️ Jangan pernah expose API Key ke publik atau taruh di kode frontend (JavaScript/HTML).

Simpan API Key di environment variable, bukan hardcode di file:

```php
// Di smartlock-config.php, gunakan cara ini:
define('SMARTLOCK_API_KEY', getenv('SMARTLOCK_API_KEY'));
```

Lalu set environment variable di server:
```bash
# Linux/cPanel
export SMARTLOCK_API_KEY=sl-a3f8b2c1d4e5f6a7b8c9

# Di file .env Laravel
SMARTLOCK_API_KEY=sl-a3f8b2c1d4e5f6a7b8c9
```

---

## Ringkasan Endpoint

| Method | Endpoint | Fungsi | Auth |
|--------|----------|--------|------|
| `POST` | `/unlock` | Buka pintu (3 detik) | X-API-Key |
| `GET` | `/status` | Status pintu & kunci | X-API-Key |
| `GET` | `/info` | Info lengkap perangkat | X-API-Key |

Semua endpoint membutuhkan header:
```
X-API-Key: <api-key-anda>
```

---

## Butuh Bantuan?

Hubungi tim teknis dengan menyertakan informasi berikut:
- **Device ID** (lihat dari endpoint `/info` atau halaman config perangkat)
- **Firmware version**
- **Pesan error** yang muncul
- **Screenshot** jika ada

---

*SmartLock PHP SDK — by Xentry Devolutions*
