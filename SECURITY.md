# PANDUAN KEAMANAN SISTEM KLINIK

## 1. AUTENTIKASI MULTI-FAKTOR (MFA/2FA)

### Cara Kerja:
- **Step 1**: User login dengan email & password
- **Step 2**: Jika 2FA enabled, system minta kode 6 digit dari Google Authenticator
- **Step 3**: Kode berubah setiap 30 detik menggunakan algoritma TOTP (RFC 6238)

### Implementasi di Backend:

#### Kode yang Digunakan:
- **Service**: `app/Services/TwoFactorService.php`
  - `generateSecret()` - Generate secret baru
  - `getCurrentCode()` - Dapatkan kode TOTP saat ini
  - `verifyCode()` - Verifikasi kode yang diinput user
  - `getQrCodeUrl()` - Generate QR code untuk Google Authenticator

#### Migrations:
```sql
-- Kolom baru di tabel users:
two_factor_secret          -- Secret key yang dishare ke Google Authenticator
two_factor_recovery_codes  -- Backup codes jika device hilang
two_factor_confirmed_at    -- Timestamp saat 2FA diaktifkan
```

#### Controller:
- `LoginController` - Handle login dengan automatic 2FA detection
- `TwoFactorController` - Setup, verify, dan disable 2FA

### Setup 2FA untuk User:
1. User masuk ke Security Settings
2. Klik "Enable Two-Factor Authentication"
3. Scan QR Code dengan Google Authenticator / Authy / Microsoft Authenticator
4. Input 6 digit kode untuk confirm
5. Simpan backup recovery codes di tempat aman

### Login dengan 2FA:
1. User input email & password
2. System redirect ke halaman "Enter 2FA Code"
3. User buka Google Authenticator dan input kode
4. Jika benar, user login. Jika salah, attempt dicatat untuk rate limiting

---

## 2. OTORISASI BERBASIS PERAN (RBAC)

### Struktur Database:

```
roles: Berisi daftar role (admin, dokter, kasir, perawat)
permissions: Berisi daftar permission (view_patients, create_appointments, dll)
role_user: Relasi antara user dengan role
permission_role: Relasi antara role dengan permission
permission_user: Direct assignment permission ke user (optional)
```

### Role yang Tersedia:

#### 1. **ADMIN**
- Akses penuh ke semua fitur
- Dapat mengelola role, permission, dan user
- Dapat melihat audit logs

#### 2. **DOKTER**
- Dapat melihat list pasien dan appointment
- Dapat membuat dan edit medical records
- Dapat membuat dan edit prescriptions
- TIDAK dapat melihat finansial & gaji

#### 3. **KASIR**
- Dapat membuat appointment baru
- Dapat melihat dan manage obat
- Dapat proses transaksi pembayaran
- Dapat print kuitansi
- TIDAK dapat melihat diagnosis (rekam medis detail)

#### 4. **PERAWAT**
- Dapat melihat list pasien dan appointment
- TIDAK dapat edit data or membuat medical record

### Implementasi:

#### Model User (Traits & Methods):
```php
$user->hasRole('dokter');        // Check if user has role
$user->hasPermission('view_patients');  // Check if user has permission
$user->hasAnyRole(['admin', 'dokter']);  // Check multiple roles
$user->recordLoginAttempt($success);     // Log login attempt
```

#### Middleware:
- `CheckRole` - Validasi role
- `CheckPermission` - Validasi permission
- `RateLimitLogin` - Prevent brute force attacks

#### Penggunaan di Routes:
```php
// Hanya admin yang bisa akses
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index']);
});

// Hanya dokter yang bisa akses
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::post('/medical-records', [MedicalRecordController::class, 'store']);
});

// Kasir dan Dokter bisa akses
Route::middleware(['auth', 'role:kasir,dokter'])->group(function () {
    Route::get('/patients', [PatientController::class, 'index']);
});
```

---

## 3. ENKRIPSI DATA SENSITIF

### Metode: AES-256-CBC

Data sensitif seperti **diagnosis**, **treatment notes**, dan Medical Records harus dienkripsi di database.

### Implementasi:

#### Trait `EncryptableAttribute`:
```php
// Di Model MedicalRecord:
use EncryptableAttribute;

protected $encrypted = ['diagnosis', 'doctor_advice'];

// Automatic encrypt saat save:
$record = MedicalRecord::create([
    'diagnosis' => 'Hipertensi stage 2'  // Automatically encrypted
]);

// Automatic decrypt saat retrieve:
echo $record->diagnosis;  // "Hipertensi stage 2" (already decrypted)
```

#### Kolom yang harus dienkripsi:
- `medical_records.diagnosis`
- `medical_records.doctor_advice`
- `medical_records.complaints`
- Sensitive patient data

### Enkripsi Key:
- Menggunakan `APP_KEY` dari `.env` (AES-256-CBC)
- JANGAN di-hardcode, JANGAN commit ke git

---

## 4. PERLINDUNGAN DARI SERANGAN OWASP

### A. SQL Injection Protection

❌ **JANGAN PERNAH:**
```php
$user = User::whereRaw("email = '" . $email . "'");  // DANGEROUS!
```

✅ **HARUS MENGGUNAKAN:**
```php
// Parameter Binding:
$user = User::where('email', $email)->first();

// Query Builder:
$users = DB::table('users')->where('email', $email)->get();
```

### B. CSRF Protection

✅ **Setiap Form harus ada:**
```blade
<form method="POST" action="/appointments">
    @csrf
    <!-- Kolom form lainnya -->
</form>
```

❌ **JANGAN submit form tanpa @csrf**

### C. XSS (Cross-Site Scripting) Protection

❌ **JANGAN:**
```blade
{!! $userInput !!}  // DANGEROUS - akan render HTML/JS
```

✅ **HARUS:**
```blade
{{ $userInput }}  // Safe - akan di-escape
```

Penggunaan `{!! !!}` hanya untuk konten yang sudah terjamin aman (misal: Markdown yang sudah di-sanitize).

---

## 5. KEAMANAN API (Jika Ada Frontend Terpisah)

### Implementasi Laravel Sanctum (untuk future):

```php
// Client request ke API harus include token:
Authorization: Bearer {token}

// Token generated saat user login
// Token memiliki masa kadaluarsa (configurable)
```

### Rate Limiting (Throttling):
- Max 5 login attempts per 15 menit
- Implement di `RateLimitLogin` middleware
- IP yang exceed akan diblock sementara

---

## 6. AUDIT LOGS (Jejak Digital)

### Cara Kerja:

Setiap perubahan data dicatat otomatis menggunakan trait `Auditable`.

#### Model dengan Audit:
```php
// Di Model (contoh: MedicalRecord):
use Auditable;

// Otomatis log ketika created:
$record = MedicalRecord::create([...]);
// → ActivityLog entry created dengan event='created'

// Otomatis log ketika updated:
$record->update(['diagnosis' => 'baru']);
// → ActivityLog entry created dengan event='updated'
// → Mencatat before & after values

// Otomatis log ketika deleted:
$record->delete();
// → ActivityLog entry created dengan event='deleted'
```

#### Database Structure:
```sql
activity_logs:
  - log_name: Nama log (default, medical_records, transactions)
  - description: Deskripsi human-readable
  - causer_id: User ID yang melakukan perubahan
  - subject_type: Model class (App\Models\MedicalRecord)
  - subject_id: ID record yang diubah
  - event: created|updated|deleted
  - properties: JSON storing before/after data
  - logged_at: Timestamp
```

#### Laporan Audit:
Admin dapat membuat laporan siapa yang mengubah apa kapan:
```
2026-03-09 14:30:45 | Dr. Budi | created | Medical Record #123
2026-03-09 15:22:10 | Dr. Budi | updated | Medical Record #123
2026-03-09 16:45:30 | Admin | deleted | Medical Record #123
```

---

## 7. LOGIN ATTEMPTS TRACKING

Setiap percobaan login dicatat untuk detection suspicious activity.

### Database:
```sql
login_attempts:
  - email: Email yang login
  - ip_address: IP address
  - user_agent: Browser/device info
  - success: true/false
  - failure_reason: user_not_found|invalid_password|2fa_failed
  - attempted_at: Timestamp
```

### Rate Limiting Logic:
```
Jika > 5 failed attempts dari IP yang sama dalam 15 menit
→ Block IP tersebut dari login selama 15 menit
```

---

## 8. SETUP CHECKLIST

### Prerequisites:
```bash
# Pastikan sudah install
composer require spatie/laravel-permission
composer require spatie/laravel-activity-log
composer require laravel/sanctum
```

### Run Migrations:
```bash
php artisan migrate
```

### Seed Roles & Permissions:
```bash
php artisan db:seed --class=RolePermissionSeeder
```

### .env Configuration:
```
APP_KEY=base64:... (pastikan sudah generate)
DB_CONNECTION=mysql (atau sesuai dengan database Anda)
```

### Test 2FA:
1. Buat user baru
2. Setup 2FA melalui Security Settings
3. Logout dan login kembali
4. Verifikasi dengan kode dari Google Authenticator

---

## 9. BEST PRACTICES

### Password:
- Minimum 8 karakter
- Mix huruf, angka, dan symbol
- User harus change password setiap 90 hari (optional)
- Hash menggunakan bcrypt (Laravel default)

### Session:
- Session timeout: 30 menit inactivity
- Regenerate token setelah important actions (login, password change)

### Database Backup:
- Backup setiap hari (encrypted)
- Keep offline backup minimal 30 hari
- Test restore secara berkala

### Monitoring:
- Set up alerts untuk:
  - Multiple failed login attempts
  - Unauthorized access attempts
  - Large data exports
  - User role changes

---

## 10. EMERGENCY PROCEDURES

### Jika Password User Terlupakan:
1. Admin generate temporary password
2. User login dengan temporary password
3. User change password setelah login
4. Log audit mencatat siapa yang reset password

### Jika 2FA Device Hilang:
1. User tidak bisa login (jika 2FA enabled)
2. Admin bisa reset 2FA dari security panel
3. User setup 2FA lagi dengan device baru
4. Old recovery codes tidak valid lagi

### Data Breach Investigation:
1. Check activity_logs untuk mencari anomali
2. Check login_attempts untuk suspicious IP
3. Force password reset untuk affected users
4. Review dan revoke API tokens jika ada

---

## Kontak & Support

Untuk pertanyaan keamanan: IT Security Team
Email: security@klinik-app.com

**Last Updated**: 2026-03-09
