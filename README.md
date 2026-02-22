# Laravel Backoffice Starter

โครงตั้งต้น (starter) สำหรับโปรเจกต์ backoffice ด้วย Laravel — เน้น **performance**, **โครงสร้างโค้ดชัดเจน**, และ **ความเป็นระเบียบ**.

## หลักการของโครงตั้งต้น

| หลักการ | รายละเอียด |
|--------|-------------|
| **Performance** | ใช้ eager loading, เลี่ยง N+1, เก็บ cache เท่าที่จำเป็น, response สั้นกระชับ |
| **โครงสร้างโค้ด** | แยก layer ชัด (Controller / Model / View), route เป็นระเบียบ, ตั้งชื่อให้สื่อความหมาย |
| **ความเป็นระเบียบ** | PSR, naming สม่ำเสมอ, ไม่ซ้ำซ้อน, comment เฉพาะจุดที่จำเป็น |

## สิ่งที่มีในโครงตั้งต้น

- **Auth**: Login / Logout (throttle 5 ครั้ง/นาที)
- **Dashboard**: หน้าแรกหลัง login (สถิติ users)
- **Users**: CRUD + ส่ง role (DataTables, pagination)
- **Roles & Permissions**: จัดการ role และ permission (Spatie)
- **Layout**: backoffice เดียว (`layouts.app`) + sidebar (Dashboard, User, Role And Permission)
- **Session**: รองรับ file หรือ database driver
- **Exception**: จัดการ 419 → redirect ไป login, unauthenticated → redirect ไป `/login`

## Tech Stack

- PHP 8.2+, Laravel 11.x
- Spatie Laravel Permission
- Yajra DataTables
- Tailwind CSS, SweetAlert2
- SQLite (dev) / MySQL (production)

## ติดตั้งและรัน

```bash
# Clone แล้วเข้าโฟลเดอร์
cd elearning.com

# Dependencies
composer install

# Environment
cp .env.example .env
php artisan key:generate

# Database (SQLite ตาม .env.example)
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# ถ้าใช้ SESSION_DRIVER=database
php artisan session:table && php artisan migrate

# รันเซิร์ฟเวอร์
php artisan serve
```

เปิด `http://127.0.0.1:8000/login`  
**Demo accounts** (หลัง seed): `developer@email.com` / `admin@email.com` / `employer@email.com` — รหัสผ่าน `password`

## โครงสร้างหลัก

```
app/
├── Http/Controllers/     # Auth, Dashboard, User, Role
├── Models/               # User (+ Spatie Role/Permission)
├── Helpers/              # AppHelper (menu, locale, etc.)
resources/views/
├── layouts/app.blade.php # Layout backoffice เดียว
├── auth/login.blade.php
├── dashboard.blade.php
├── users/                # index, form
├── roles/                # index, form
└── components/          # เก็บไว้ใช้ต่อ (form, data-table, ui)
routes/web.php            # auth + dashboard + users + roles
```

## ขยายโปรเจกต์ต่อ

- เพิ่มฟีเจอร์ใหม่: สร้าง Controller + Model + migration + view ภายใต้หลักการเดิม (performance, โครงสร้าง, ความเป็นระเบียบ)
- ดูแนวทางเพิ่มใน `DEVELOPMENT.md`

## License

MIT
