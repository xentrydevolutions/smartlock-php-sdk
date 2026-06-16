# SmartLock ESP32 - Panduan Integrasi Lengkap

Dokumen ini menjelaskan cara integrasi SmartLock dari awal pemasangan sampai bisa digunakan di sistem User.

---

## FASE 1: Pemasangan Hardware di Kantor

### Step 1: Pasang Hardware
1. Pasang ESP32 + W5500 module + relay ke pintu
2. Hubungkan sensor pintu (opsional)
3. Colok kabel LAN ke port jaringan kantor (yang sudah terhubung VPN)
4. Nyalakan alat

### Step 2: Konfigurasi Jaringan (AP Mode)
1. Alat otomatis buka WiFi `SmartLock-Setup`
2. Connect HP/laptop ke WiFi tersebut
3. Buka browser: `http://192.168.4.1`
4. Tab **LAN/VPN**:
   - Tanya ke IT kantor: "IP berapa yang bisa saya pakai?"
   - Contoh: `10.8.0.100`
   - Gateway: `10.8.0.1` (tanya IT kantor)
   - Subnet: `255.255.255.0`
   - Klik **Simpan & Restart**

### Step 3: Verifikasi Koneksi
1. Alat restart, sekarang dapat IP `10.8.0.100`
2. Disconnect dari WiFi `SmartLock-Setup`
3. Connect kembali ke WiFi/LAN kantor
4. Buka browser: `http://10.8.0.100`
5. Kalau muncul halaman config → **berhasil terhubung**

### Step 4: Setting API Key (Security)
1. Tab **Security**
2. Catat **Device ID** yang muncul (contoh: `SL-DEADBEEF0001`)
3. Generate API Key:
   - Bisa pakai: https://www.random.org/strings/
   - Atau command: `openssl rand -hex 32`
   - Contoh hasil: `sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5`
4. Isi API Key di form
5. Klik **Simpan & Restart**

### Step 5: Catat Informasi Device
Tulis di notes/kertas untuk diserahkan ke User:
```
Device ID: SL-DEADBEEF0001
IP Address: 10.8.0.100
API Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5
```

**Pemasangan selesai!** Device sudah siap diintegrasikan.

---

## FASE 2: Integrasi ke Sistem User

User bisa pilih 2 metode integrasi:

### Metode A: HTTP Request Langsung (Universal)
### Metode B: Pakai SDK PHP (Lebih Mudah)

---

# METODE A: HTTP Request Langsung


## Yang DiPerlu:

1. **IP Address**: `10.8.0.100`
2. **API Key**: `sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5`
3. **Dokumentasi endpoint** (lihat bagian "API Endpoints" di bawah)

## Cara Integrasi:

User tinggal kirim HTTP request dari backend mereka ke ESP32.

### Contoh: Laravel/PHP
```php
use Illuminate\Support\Facades\Http;

public function unlockDoor()
{
    // 1. Validasi user (logic User sendiri)
    $user = auth()->user();
    if (!$user->canAccessDoor()) {
        return response()->json(['error' => 'No access'], 403);
    }
    
    // 2. Kirim request ke SmartLock
    $response = Http::withHeaders([
        'X-API-Key' => 'sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5'
    ])->post('http://10.8.0.100/unlock');
    
    // 3. Return response
    return $response->json();
}
```

### Contoh: Node.js/Express
```javascript
const axios = require('axios');

app.post('/api/unlock', async (req, res) => {
    try {
        // 1. Validasi user (logic User sendiri)
        const user = req.user;
        if (!user.canAccessDoor()) {
            return res.status(403).json({ error: 'No access' });
        }
        
        // 2. Kirim request ke SmartLock
        const response = await axios.post(
            'http://10.8.0.100/unlock',
            {},
            { headers: { 'X-API-Key': 'sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5' } }
        );
        
        res.json(response.data);
    } catch (error) {
        res.status(500).json({ error: 'Device not responding' });
    }
});
```

### Contoh: Python/Flask
```python
import requests

@app.route('/api/unlock', methods=['POST'])
def unlock():
    # 1. Validasi user (logic User sendiri)
    user = get_current_user()
    if not user.can_access_door():
        return jsonify({'error': 'No access'}), 403
    
    # 2. Kirim request ke SmartLock
    response = requests.post(
        'http://10.8.0.100/unlock',
        headers={'X-API-Key': 'sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5'}
    )
    
    return jsonify(response.json())
```

### Testing Manual (cURL)
```bash
# Buka pintu
curl -X POST http://10.8.0.100/unlock \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5"

# Cek status
curl http://10.8.0.100/status \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5"

# Cek info device
curl http://10.8.0.100/info \
  -H "X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5"
```

---

# METODE B: Pakai SDK PHP


## Yang Perlukan:

1. **Folder SDK**: `smartlock-integration/` (2 file)
2. **IP Address**: `10.8.0.100`
3. **API Key**: `sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5`

## Isi Folder SDK:

```
smartlock-integration/
├── smartlock-config.php    ← File konfigurasi (IP & API Key)
└── smartlock.php            ← Class untuk komunikasi ke ESP32
```

### File 1: `smartlock-config.php`
**Fungsi:** Tempat setting IP dan API Key

cukup edit file ini untuk ganti IP dan API Key:
```php
<?php
define('SMARTLOCK_IP',      '10.8.0.100');
define('SMARTLOCK_PORT',    80);
define('SMARTLOCK_API_KEY', 'sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5');
define('SMARTLOCK_TIMEOUT', 5);
```

**Kenapa dipisah?**
- User cuma edit 1 file untuk ganti setting
- Tidak perlu edit code di `smartlock.php`

### File 2: `smartlock.php`
**Fungsi:** Class untuk komunikasi ke ESP32

Berisi method-method untuk kontrol SmartLock:
```php
<?php
class SmartLock {
    public function unlock()     // Buka pintu
    public function getStatus()  // Cek status pintu
    public function getInfo()    // Info lengkap device
    public function ping()       // Health check
    public function isOnline()   // Cek device online/offline
}
```

**Kenapa dipisah?**
- User tidak perlu tahu cara kirim HTTP request
- Tinggal panggil method, sisanya SDK yang urus

## Cara Setup SDK:

### Step 1: Copy SDK ke Project
copy folder `smartlock-integration/` ke project mereka:
```
project-backend-User/
├── app/
├── config/
├── smartlock-integration/          ← folder SDK
│   ├── smartlock-config.php
│   └── smartlock.php
└── ...
```

### Step 2: Edit Konfigurasi
buka `smartlock-integration/smartlock-config.php`, edit:
```php
define('SMARTLOCK_IP',      '10.8.0.100');  // IP smartlock
define('SMARTLOCK_API_KEY', 'sl-xxx');      // API Key smartlock
```

**Selesai setup!** Tinggal pakai.

## Cara  Pakai SDK:

### Contoh 1: Buka Pintu
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

// 1. Validasi user (logic User sendiri)
$user = getCurrentUser();
if (!$user->canAccessDoor()) {
    die('No access');
}

// 2. Buka pintu pakai SDK
$lock = new SmartLock();
$result = $lock->unlock();

if ($result['success']) {
    echo "Pintu berhasil dibuka";
} else {
    echo "Gagal: " . $result['message'];
}
```

### Contoh 2: Cek Status Pintu
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();
$status = $lock->getStatus();

if ($status) {
    echo "Door sensor: " . $status['door_sensor'];      // "open" atau "closed"
    echo "Lock command: " . $status['lock_command'];    // "locked" atau "unlocked"
} else {
    echo "Device offline";
}
```

### Contoh 3: Cek Device Online/Offline
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();

if ($lock->isOnline()) {
    echo "Device online";
} else {
    echo "Device offline";
}
```

### Contoh 4: Info Lengkap Device (Monitoring)
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();
$info = $lock->getInfo();

if ($info) {
    echo "Device ID: " . $info['device_id'];
    echo "Firmware: " . $info['firmware_version'];
    echo "Uptime: " . $info['uptime_seconds'] . " detik";
    echo "Connection: " . $info['connection_type'];
    echo "IP: " . $info['ip_address'];
    echo "Total unlocks: " . $info['total_unlocks'];
}
```

### Contoh 5: Integrasi di Laravel Controller
```php
<?php
namespace App\Http\Controllers;

require_once base_path('smartlock-integration/smartlock-config.php');
require_once base_path('smartlock-integration/smartlock.php');

class DoorController extends Controller
{
    public function unlock(Request $request)
    {
        // 1. Validasi user
        $user = auth()->user();
        if (!$user->hasPermission('door.unlock')) {
            return response()->json(['error' => 'No access'], 403);
        }
        
        // 2. Buka pintu pakai SDK
        $lock = new \SmartLock();
        $result = $lock->unlock();
        
        if ($result['success']) {
            // 3. Log ke database
            \App\Models\AccessLog::create([
                'user_id' => $user->id,
                'action' => 'unlock',
                'status' => 'success',
            ]);
            
            return response()->json(['success' => true, 'message' => 'Pintu terbuka']);
        }
        
        return response()->json(['success' => false, 'message' => 'Device tidak merespons'], 500);
    }
    
    public function status()
    {
        $lock = new \SmartLock();
        $status = $lock->getStatus();
        
        return $status 
            ? response()->json($status) 
            : response()->json(['error' => 'Device offline'], 500);
    }
}
```

## Alur Komunikasi SDK:

```
User buat file unlockDoor.php
    ↓
require smartlock.php
    ↓
new SmartLock() → otomatis load smartlock-config.php
    ↓
$lock->unlock() → kirim HTTP POST ke ESP32 (10.8.0.100)
    ↓
ESP32 terima request → validasi API Key → buka pintu
    ↓
ESP32 return response → SDK return ke User
```

## Testing SDK (Setelah Setup)

Setelah User setup SDK, mereka bisa test dengan script berikut:

### Test 1: Cek Koneksi
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();

if ($lock->isOnline()) {
    echo "✓ Device online\n";
} else {
    echo "✗ Device offline\n";
}
```

### Test 2: Buka Pintu
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();
$result = $lock->unlock();

if ($result['success']) {
    echo "✓ Pintu berhasil dibuka\n";
} else {
    echo "✗ Gagal: " . $result['message'] . "\n";
}
```

### Test 3: Cek Status
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();
$status = $lock->getStatus();

if ($status) {
    echo "Door sensor: " . $status['door_sensor'] . "\n";
    echo "Lock command: " . $status['lock_command'] . "\n";
} else {
    echo "✗ Device offline\n";
}
```

### Test 4: Cek Info Device
```php
<?php
require_once 'smartlock-integration/smartlock-config.php';
require_once 'smartlock-integration/smartlock.php';

$lock = new SmartLock();
$info = $lock->getInfo();

if ($info) {
    echo "Device ID: " . $info['device_id'] . "\n";
    echo "Firmware: " . $info['firmware_version'] . "\n";
    echo "Uptime: " . $info['uptime_seconds'] . " detik\n";
    echo "Connection: " . $info['connection_type'] . "\n";
    echo "IP: " . $info['ip_address'] . "\n";
    echo "Total unlocks: " . $info['total_unlocks'] . "\n";
} else {
    echo "✗ Device offline\n";
}
```

**Cara menjalankan test:**
```bash
php test-connection.php
php test-unlock.php
php test-status.php
php test-info.php
```

---

# API Endpoints

Semua endpoint memerlukan header `X-API-Key`.

## 1. Buka Pintu
```
POST /unlock
```

**Header:**
```
X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5
```

**Response Berhasil (200):**
```json
{ "success": true, "message": "Unlocked" }
```

**Response Sudah Terbuka (409):**
```json
{ "success": false, "message": "Already unlocking" }
```

**Response Unauthorized (401):**
```json
{ "success": false, "message": "Unauthorized" }
```

---

## 2. Status Pintu
```
GET /status
```

**Header:**
```
X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5
```

**Response (200):**
```json
{
  "door_sensor": "closed",
  "lock_command": "locked"
}
```

| Field          | Nilai                      | Keterangan              |
|----------------|----------------------------|-------------------------|
| `door_sensor`  | `"open"` / `"closed"`      | Status sensor pintu     |
| `lock_command` | `"locked"` / `"unlocked"`  | Status perintah kunci   |

---

## 3. Info Device (Monitoring)
```
GET /info
```

**Header:**
```
X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5
```

**Response (200):**
```json
{
  "device_id": "SL-DEADBEEF0001",
  "firmware_version": "1.0.0",
  "uptime_seconds": 86400,
  "connection_type": "LAN",
  "ip_address": "10.8.0.100",
  "door_sensor": "closed",
  "lock_command": "locked",
  "last_unlock_timestamp": 1705305045,
  "total_unlocks": 127
}
```

**Kegunaan:**
- Monitoring status device dari jarak jauh
- Troubleshooting koneksi
- Tracking usage statistics

---

## 4. Ping (Health Check)
```
GET /ping
```

**Header:**
```
X-API-Key: sl-a3f8b2c1d4e5f6a7b8c9d0e1f2a3b4c5
```

**Response (200):**
```json
{
  "status": "ok",
  "device_id": "SL-DEADBEEF0001",
  "timestamp": 1705305045
}
```

**Kegunaan:**
- Health check cepat
- Monitoring uptime
- Verifikasi koneksi

---

# Perbandingan Metode A vs B

| Aspek | Metode A (HTTP Langsung) | Metode B (SDK PHP) |
|-------|--------------------------|---------------------|
| **Bahasa** | Semua bahasa | PHP only |
| **Setup** | Tidak perlu file tambahan | Copy 2 file SDK |
| **Kemudahan** | Perlu tahu HTTP request | Tinggal panggil method |
| **Fleksibilitas** | Sangat fleksibel | Terbatas di PHP |
| **Cocok untuk** | User besar dengan tim IT | User PHP yang mau cepat |

---

# Troubleshooting

## Device Tidak Merespons
1. Cek koneksi LAN: `ping 10.8.0.100`
2. Cek power supply
3. Restart device
4. Cek kabel LAN tidak putus

## Error 401 Unauthorized
- API Key salah atau tidak dikirim
- Pastikan header `X-API-Key` ada di setiap request
- Cek API Key di web config device (tab Security)

## Error 409 Already Unlocking
- Pintu sedang dalam proses unlock (3 detik)
- Tunggu hingga selesai, lalu coba lagi

## Device Offline (SDK)
```php
$lock = new SmartLock();
if (!$lock->isOnline()) {
    echo "Device offline, cek koneksi";
}
```

---

# Checklist Serah Terima ke User

**Yang Harus Diserahkan:**

- [ ] Device sudah terpasang dan terhubung ke jaringan
- [ ] Device ID sudah dicatat
- [ ] IP Address sudah dicatat
- [ ] API Key sudah dicatat
- [ ] Folder SDK (jika pakai Metode B)
- [ ] Dokumentasi ini
- [ ] Nomor kontak untuk support

**Yang Harus Dikonfirmasi:**

- [ ] Device bisa di-ping dari backend User
- [ ] Endpoint `/ping` bisa diakses
- [ ] Endpoint `/unlock` berhasil buka pintu
- [ ] User sudah paham cara integrasi
- [ ] User sudah test di sistem mereka

---

# Support

Untuk pertanyaan teknis atau troubleshooting, hubungi dengan menyertakan:
- Device ID (dari endpoint `/info` atau web config)
- Firmware version
- Log error (jika ada)
- Screenshot (jika perlu)
