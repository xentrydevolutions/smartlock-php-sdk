<?php

define('SMARTLOCK_IP',      '192.168.100.92');
define('SMARTLOCK_PORT',    80);

// API Key — harus sama persis dengan yang dikonfigurasi di firmware ESP32
// Generate API Key: openssl rand -hex 32
// Atau gunakan: https://www.random.org/strings/
// Contoh: 'sl-7f3a9c2e1b4d8f6a0e5c3b7d9f2a4e8c'
define('SMARTLOCK_API_KEY', '	sl-default-key-change-me');

// Timeout koneksi ke ESP32 dalam detik
define('SMARTLOCK_TIMEOUT', 5);
