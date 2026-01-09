# Setup & Testing - Role-Based Authentication

## Langkah Setup

### 1. Migration Database
```bash
php artisan migrate
```

### 2. Seed Database (Opsional - untuk data demo)
```bash
php artisan db:seed
```

## Demo Credentials

Setelah seed, Anda dapat login dengan akun berikut:

### Admin Account
- Email: `admin@example.com`
- Password: `password`
- Role: Admin
- Redirect: `/admin` (Filament Dashboard)

### Customer Account
- Email: `customer@example.com`
- Password: `password`
- Role: Customer
- Redirect: `/` (Shop Homepage)

## Flow Login

### Untuk Admin:
1. Kunjungi `/login`
2. Masukkan email admin dan password
3. Otomatis redirect ke `/admin` (Filament Dashboard)

### Untuk Customer:
1. Kunjungi `/login`
2. Masukkan email customer dan password
3. Otomatis redirect ke `/` (Shop Homepage)
4. Dapat melihat dropdown menu profil di navbar

### Untuk Register:
1. Kunjungi `/register`
2. Isi form dengan data lengkap
3. Otomatis dijadikan customer (role = 'customer')
4. Langsung login & redirect ke toko

## Routes yang Tersedia

| Route | Method | Description |
|-------|--------|-------------|
| `/login` | GET/POST | Login page & process |
| `/register` | GET/POST | Register page & process |
| `/logout` | POST | Logout (form action) |
| `/` | GET | Shop homepage |
| `/product/{id}` | GET | Product detail page |
| `/admin` | GET | Admin Filament Dashboard |

## File-File yang Dibuat/Dimodifikasi

### New Files:
- `app/Http/Controllers/AuthController.php` - Auth logic
- `app/Http/Middleware/AdminRole.php` - Admin role middleware
- `app/Http/Middleware/CustomerRole.php` - Customer role middleware
- `resources/views/auth/login.blade.php` - Login form
- `resources/views/auth/register.blade.php` - Register form
- `database/migrations/2026_01_08_000000_add_role_to_users_table.php` - Add role column

### Modified Files:
- `app/Models/User.php` - Added 'role' to fillable
- `routes/web.php` - Added auth routes
- `resources/views/layouts/shop.blade.php` - Updated navbar with auth links
- `database/seeders/DatabaseSeeder.php` - Add demo users
- `database/factories/UserFactory.php` - Add role to factory
- `bootstrap/app.php` - Register middleware aliases

## Security

- Password hashing menggunakan bcrypt
- Session regeneration saat login/logout
- Protected routes dengan middleware
- Role-based redirect untuk keamanan

## Testing

```bash
# Run application
php artisan serve

# Visit shop
http://127.0.0.1:8000

# Try login
http://127.0.0.1:8000/login

# Try admin
http://127.0.0.1:8000/admin (dengan admin account)
```
