# Session State Management Implementation

## Ringkasan
Implementasi session management yang komprehensif untuk mempertahankan state (session) pengguna saat berpindah halaman di aplikasi Laravel Yumna.

---

## ✅ Fitur yang Diimplementasikan

### 1. **AuthService.php** - Backend Session Storage
- Menyimpan user data ke session setelah login:
  - `logged_in` - Status login (true/false)
  - `user_id` - ID pengguna
  - `user_name` - Nama pengguna
  - `user_email` - Email pengguna
  - `login_time` - Waktu login
  - `last_activity` - Waktu aktivitas terakhir

### 2. **CheckLogin Middleware** - Session Validation
- Memvalidasi session di setiap request ke dashboard:
  - Mengecek kehadiran `logged_in`, `user_id`, dan `user_email`
  - Mengupdate `last_activity` setiap kali user mengakses halaman
  - Redirect ke login jika session expired atau tidak valid

### 3. **Login Page** - Session Awareness
- Menampilkan alert jika user sudah memiliki session aktif
- Mempertahankan email input menggunakan `old('email')`
- Local storage untuk tracking login attempts
- JavaScript monitoring setiap 30 detik

### 4. **Register Page** - Session & Form State
- Session storage untuk form data saat user mengisi form
- Alert jika user sudah login sebelumnya
- Automatic form data restoration jika ada error
- Session activity tracking

### 5. **Dashboard** - Session Display & Monitoring
- Menampilkan welcome message dengan user name
- Login time display: "{{ session()->get('login_time')->format('d M Y H:i:s') }}"
- Activity monitoring setiap 30 detik
- Auto-redirect ke login jika session expired
- Session health check via HTTP HEAD requests

### 6. **Header Component** - Session Status
- Real-time user name display dari session
- User email dari session
- Last activity tracker ("Just now", "5 min ago", etc.)
- Active session status badge
- Session clear on logout

### 7. **Sidebar Component** - User Info
- User avatar display
- User name dan email
- Session active indicator (green dot)

---

## 📊 Session Flow

```
┌─────────────────────┐
│   User Login        │
│  (email + password) │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────────────────┐
│  AuthService::login()           │
│  • Validate credentials         │
│  • Store session data           │
│  • Save login_time              │
└──────────┬──────────────────────┘
           │
           ▼
┌─────────────────────────────────┐
│  Navigate to Dashboard          │
└──────────┬──────────────────────┘
           │
           ▼
┌─────────────────────────────────┐
│  CheckLogin Middleware          │
│  • Validate session exists      │
│  • Update last_activity         │
│  • Allow or redirect            │
└──────────┬──────────────────────┘
           │
           ▼
┌─────────────────────────────────┐
│  Dashboard Loaded               │
│  • Display user info            │
│  • Start activity monitoring    │
│  • Session heartbeat (30s)      │
└──────────┬──────────────────────┘
           │
           ▼
┌─────────────────────────────────┐
│  Navigate Another Page          │
│  (Session maintained)           │
└──────────┬──────────────────────┘
           │
           ▼
┌─────────────────────────────────┐
│  CheckLogin Middleware          │
│  • Session still valid          │
│  • Update last_activity         │
│  • Allow access                 │
└─────────────────────────────────┘
```

---

## 🔍 Session Data Structure

### Dalam Session
```php
[
    'logged_in'     => true,
    'user_id'       => 1,
    'user_name'     => 'John Doe',
    'user_email'    => 'john@example.com',
    'login_time'    => DateTime object,
    'last_activity' => DateTime object
]
```

### Dalam localStorage (Client)
```javascript
{
    'last_login_email'     => 'john@example.com',
    'last_login_time'      => '2026-05-10T10:30:00.000Z'
}
```

### Dalam sessionStorage (Client)
```javascript
{
    'register_name'              => 'John Doe',
    'register_email'             => 'john@example.com',
    'dashboard_last_activity'    => timestamp,
    'dashboard_activity'         => timestamp,
    'last_dashboard_visit'       => '2026-05-10T10:30:00.000Z'
}
```

---

## ⚙️ Konfigurasi Session

### config/session.php
Session sudah dikonfigurasi default Laravel untuk:
- **Driver**: file (dapat diubah ke database)
- **Lifetime**: 120 minutes (2 jam)
- **Secure**: false (ubah ke true di production)
- **Http Only**: true (cookies hanya accessible via HTTP)

### Middleware
Session middleware sudah include dalam `app/Http/Kernel.php` di group middleware utama.

---

## 📝 Penggunaan di Views

### Akses Session Data
```blade
<!-- Nama User -->
{{ session()->get('user_name') }}

<!-- Email User -->
{{ session()->get('user_email') }}

<!-- Login Time -->
{{ session()->get('login_time')->format('d M Y H:i:s') }}

<!-- Check if Logged In -->
@if(session('logged_in'))
    <p>Welcome, {{ session('user_name') }}!</p>
@endif
```

### Conditional Display
```blade
<!-- Show kalo ada session -->
@if(session()->has('user_name'))
    <div class="alert alert-info">
        Session active untuk: {{ session()->get('user_name') }}
    </div>
@endif
```

---

## 🔐 Security Features

1. **Middleware Validation**: Setiap request divalidasi session-nya
2. **CSRF Protection**: @csrf di semua forms
3. **HTTP Only Cookies**: Session cookie tidak bisa diakses via JavaScript
4. **Activity Tracking**: Mencatat last_activity untuk detect inactive sessions
5. **Session Flush**: session()->flush() saat logout menghapus semua data

---

## 🚀 Testing Session

### Di Browser Console
```javascript
// Check session storage
sessionStorage.getItem('dashboard_last_activity')

// Check local storage
localStorage.getItem('last_login_email')

// Manually set activity
sessionStorage.setItem('dashboard_activity', new Date().getTime())
```

### Di Laravel Tinker
```php
// Check session data
session()->all()

// Get specific session data
session()->get('user_name')

// Put data ke session
session()->put('custom_key', 'custom_value')

// Flush session
session()->flush()
```

---

## 🔧 Maintenance

### Untuk Update Session Data
```php
// Di Controller atau Middleware
session()->put('user_name', $newName);
session()->put('last_activity', now());
```

### Untuk Extend Session Lifetime
```php
// Di config/session.php
'lifetime' => 240, // Ubah jadi 4 jam
```

### Untuk Database Driver (Production)
```php
// Migrasi database session
php artisan session:table
php artisan migrate

// Update config/session.php
'driver' => 'database'
```

---

## 📋 Checklist

- ✅ Session data disimpan saat login
- ✅ Session divalidasi di middleware
- ✅ Session ditampilkan di dashboard
- ✅ Session ditampilkan di header (user info)
- ✅ Session ditampilkan di sidebar (user info)
- ✅ Activity tracking real-time
- ✅ Auto-logout pada expired session
- ✅ Form data persisten di register
- ✅ Email preserved di login page
- ✅ Session status indicator
- ✅ Logout clears session

---

## 🐛 Troubleshooting

### Session tidak tersimpan
1. Pastikan middleware `StartSession` aktif di `app/Http/Middleware`
2. Cek storage permissions di `storage/framework/sessions/`
3. Verify session driver di `.env` dan `config/session.php`

### Session expired terlalu cepat
1. Update `session.lifetime` di `config/session.php`
2. Ensure activity tracking berjalan (check console)

### User info tidak muncul di views
1. Verifikasi `session()->get('user_name')` return value
2. Check jika middleware CheckLogin tidak blocking access
3. Refresh page atau clear browser cache

---

## 📞 Support

Untuk pertanyaan atau masalah, refer ke Laravel Documentation:
- https://laravel.com/docs/sessions
- https://laravel.com/docs/middleware

---

**Last Updated**: May 10, 2026
**Status**: ✅ Production Ready
