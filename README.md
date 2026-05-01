# ระบบจัดการเครื่องดื่มและการสั่งซื้อ (Drink Management & Ordering System)

## 📋 ภาพรวมโครงการ

ระบบจัดการเครื่องดื่มและการสั่งซื้อ เป็นแอปพลิเคชันเว็บที่สร้างด้วย Laravel 11 ซึ่งออกแบบมาเพื่อให้ผู้ดูแลระบบสามารถจัดการเครื่องดื่มได้และให้ผู้ใช้สามารถสั่งซื้อเครื่องดื่มพร้อมการตรวจสอบสินค้าคงคลัง

## ✨ ฟีเจอร์หลักของระบบ

### 1. **ระบบการยืนยันตัวจำเพาะ (Authentication System)**

#### การสมัครสมาชิก (Registration)
- ผู้ใช้สามารถสมัครสมาชิกใหม่ได้โดยกรอกข้อมูล
- บันทึกข้อมูลลงในตาราง `users` ของฐานข้อมูล
- ตั้งค่า role เป็น user เป็นค่าเริ่มต้น
- **ไฟล์ที่เกี่ยวข้อง**: `RegisterController.php`

#### การเข้าสู่ระบบ (Login)
- ตรวจสอบข้อมูลอีเมล และรหัสผ่าน
- ใช้ Laravel Authentication (Auth facade)
- สร้าง session หลังจากเข้าสู่ระบบสำเร็จ
- ผู้ใช้ที่เข้าสู่ระบบจะได้รับการป้องกันด้วย middleware `auth.admin`
- **ไฟล์ที่เกี่ยวข้อง**: `AuthController.php`

#### การออกจากระบบ (Logout)
- ลบ session ของผู้ใช้
- ยกเลิก token CSRF
- เปลี่ยนเส้นทางกลับไปหน้าแรก
- **ไฟล์ที่เกี่ยวข้อง**: `AuthController.php`

### 2. **ระบบการจัดการเครื่องดื่ม (Product Management)**

#### ดูรายการเครื่องดื่ม (Menu)
- แสดงรายการเครื่องดื่มทั้งหมดจากฐานข้อมูล
- แสดงจำนวนสินค้าทั้งหมดที่มีในระบบ
- ดึงข้อมูลจาก Model `Product` ผ่าน `ProductsController`
- **Routes**: `GET /menu`
- **ไฟล์ที่เกี่ยวข้อง**: `ProductsController.php`, `Menu.blade.php`

#### เพิ่มเครื่องดื่มใหม่ (Add Drink)
- เฉพาะผู้ดูแลระบบเท่านั้นที่สามารถเพิ่มเครื่องดื่มได้
- กรอกข้อมูล: ชื่อ, คำอธิบาย, ราคา, จำนวนคงคลัง
- ตรวจสอบความถูกต้องของข้อมูล:
  - ชื่อ: ต้องไม่ซ้ำกับเครื่องดื่มที่มีอยู่
  - ราคา: ต้องเป็นตัวเลข
  - จำนวนคงคลัง: ต้องเป็นจำนวนเต็มบวก
- **Routes**: `GET /add-drink`, `POST /add-drink`
- **ไฟล์ที่เกี่ยวข้อง**: `ProductsController::create()`, `ProductsController::store()`, `AddDrink.blade.php`

#### แก้ไขข้อมูลเครื่องดื่ม (Edit Drink)
- แก้ไขข้อมูลเครื่องดื่มที่มีอยู่
- ตรวจสอบความถูกต้องอีกครั้ง
- อัปเดตข้อมูลในฐานข้อมูล
- **ไฟล์ที่เกี่ยวข้อง**: `ProductsController::edit()`, `ProductsController::update()`, `EditDrink.blade.php`

#### ลบเครื่องดื่ม (Delete Drink)
- ลบเครื่องดื่มออกจากระบบ
- ลบข้อมูลออกจากฐานข้อมูล
- **ไฟล์ที่เกี่ยวข้อง**: `ProductsController::destroy()`

### 3. **ระบบการค้นหาเครื่องดื่ม (Search System)**

#### ค้นหาแบบ LIKE Query
- ค้นหาเครื่องดื่มตามชื่อ
- ใช้ `LIKE` SQL query เพื่อค้นหาแบบบางส่วน
- ส่งผลมาแสดงในหน้าเมนู หรือหน้าชำระเงิน
- **Routes**: `GET /products/search`, `GET /search`
- **ไฟล์ที่เกี่ยวข้อง**: `ProductsController::search()`, `ProductsController::searchProduct()`

### 4. **ระบบการชำระเงิน (Payment System)**

#### ดูหน้าชำระเงิน (Payment Page)
- แสดงรายการเครื่องดื่มที่สามารถเลือกได้
- ผู้ใช้สามารถเลือกเครื่องดื่มและระบุจำนวนที่ต้องการ
- **Routes**: `GET /payment`
- **ไฟล์ที่เกี่ยวข้อง**: `PaymentController::index()`, `Payment.blade.php`

#### บันทึกรายการสั่งซื้อ (Store Order)
```
กระบวนการทำงาน:
1. รับรายการเครื่องดื่มที่ผู้ใช้เลือก
2. ตรวจสอบสินค้าคงคลังสำหรับแต่ละรายการ
   - ถ้าสินค้ากำลังหมด: เพิ่มไปในรายการ "out of stock"
   - ถ้าสินค้าเพียงพอ: ลดจำนวนคงคลัง และเพิ่มไปในรายการสินค้าที่ถูกเลือก
3. ตรวจสอบว่ามีสินค้าที่หมดสต็อกหรือไม่
   - ถ้ามี: ส่งข้อมูลข้อผิดพลาดกลับ
   - ถ้าไม่มี: คำนวณราคารวม
4. เก็บรายการสินค้าและราคารวมไว้ใน session
5. เปลี่ยนเส้นทางไปยังหน้า Bill
```
- **Routes**: `POST /payment/store`
- **ไฟล์ที่เกี่ยวข้อง**: `PaymentController::store()`

#### ดูใบเรียก (View Bill)
- แสดงรายการสินค้าที่ซื้อ
- แสดงราคารวม
- ดึงข้อมูลจาก session ที่บันทึกไว้ในขั้นตอนก่อนหน้า
- **Routes**: `GET /bill`
- **ไฟล์ที่เกี่ยวข้อง**: `PaymentController::showBill()`, `Bill.blade.php`

## 🏗️ สถาปัตยกรรมโครงการ (Project Architecture)

### โครงสร้างไฟล์และโฟลเดอร์

```
Assignment2/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Control ระบบเข้า-ออกจากระบบ
│   │   │   ├── ProductsController.php      # Control ระบบจัดการเครื่องดื่ม
│   │   │   ├── PaymentController.php       # Control ระบบชำระเงิน
│   │   │   ├── RegisterController.php      # Control ระบบสมัครสมาชิก
│   │   │   └── Controller.php
│   │   └── Middleware/
│   │       └── AuthAdmin.php               # ป้องกันการเข้าถึงเฉพาะผู้ที่ได้รับอนุญาต
│   ├── Models/
│   │   ├── User.php                        # Model สำหรับผู้ใช้
│   │   └── Product.php                     # Model สำหรับเครื่องดื่ม
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php        # สร้างตาราง users
│   │   ├── 0001_01_01_000001_create_cache_table.php        # สร้างตาราง cache
│   │   ├── 0001_01_01_000002_create_jobs_table.php         # สร้างตาราง jobs
│   │   └── 2024_10_27_145302_create_products_table.php     # สร้างตาราง products
│   ├── factories/
│   │   └── UserFactory.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php               # หน้าแรก
│   │   └── contents/
│   │       ├── login.blade.php             # หน้าเข้าสู่ระบบ
│   │       ├── Menu.blade.php              # หน้าเมนูเครื่องดื่ม
│   │       ├── AddDrink.blade.php          # หน้าเพิ่มเครื่องดื่ม
│   │       ├── EditDrink.blade.php         # หน้าแก้ไขเครื่องดื่ม
│   │       ├── Payment.blade.php           # หน้าชำระเงิน
│   │       ├── Bill.blade.php              # หน้าใบเรียก
│   │       └── welcomelogin.blade.php      # หน้าต้อนรับผู้เข้าสู่ระบบ
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   ├── web.php                             # กำหนด route ของเว็บแอปพลิเคชัน
│   └── console.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── composer.json                           # ข้อมูล dependencies ของ PHP
├── package.json                            # ข้อมูล dependencies ของ JavaScript
├── vite.config.js                          # ค่าคำสั่งสำหรับ Vite (Build tool)
└── phpunit.xml                             # ค่าคำสั่งสำหรับ PHPUnit (Testing tool)
```

### ฐานข้อมูล (Database Schema)

#### ตาราง Users
```sql
- id (Primary Key)
- name (ชื่อผู้ใช้)
- email (อีเมลผู้ใช้ - Unique)
- password (รหัสผ่าน - Hashed)
- role (บทบาทผู้ใช้: 'admin', 'user')
- remember_token
- email_verified_at
- created_at, updated_at
```

#### ตาราง Products
```sql
- id (Primary Key)
- name (ชื่อเครื่องดื่ม - Unique)
- description (คำอธิบายเครื่องดื่ม)
- price (ราคาเครื่องดื่ม)
- stock (จำนวนคงคลัง)
- created_at, updated_at
```

## 🛠️ วิธีการติดตั้ง (Installation)

### ความต้องการของระบบ (System Requirements)
- PHP >= 8.2
- Composer
- Node.js และ npm
- Database (MySQL/PostgreSQL)

### ขั้นตอนการติดตั้ง

1. **Clone หรือ Copy Project**
```bash
cd Assignment2
```

2. **ติดตั้ง PHP dependencies**
```bash
composer install
```

3. **ติดตั้ง Node.js dependencies**
```bash
npm install
```

4. **สร้าง .env file**
```bash
cp .env.example .env
```

5. **สร้าง Application Key**
```bash
php artisan key:generate
```

6. **ตั้งค่าฐานข้อมูลใน .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=drinks_db
DB_USERNAME=root
DB_PASSWORD=
```

7. **รันการ Migration**
```bash
php artisan migrate
```

8. **(Optional) Seed ข้อมูล**
```bash
php artisan db:seed
```

9. **สร้าง Storage Link**
```bash
php artisan storage:link
```

10. **เรียกใช้ Development Server**
```bash
php artisan serve
```

11. **สำหรับ Frontend (ใน Terminal อื่น)**
```bash
npm run dev
```

แล้วเปิด browser ไปที่ `http://localhost:8000`

## 🔐 ระบบความปลอดภัย (Security)

### Middleware Authentication
- ใช้ `auth.admin` middleware เพื่อป้องกันการเข้าถึงเฉพาะผู้ที่ได้รับอนุญาต
- ตรวจสอบการเข้าสู่ระบบและบทบาทของผู้ใช้ในทุกๆ route ที่ป้องกัน

### Validation
- ตรวจสอบข้อมูลในทุกๆ request
- ตรวจสอบความไม่ซ้ำกันของชื่อเครื่องดื่ม
- ตรวจสอบประเภทข้อมูล (numeric, integer)

### Password Hashing
- รหัสผ่านจะถูก hash ก่อนบันทึกลงฐานข้อมูล
- ใช้ Bcrypt hashing algorithm

### CSRF Protection
- ใช้ CSRF tokens เพื่อป้องกัน Cross-Site Request Forgery
- Token จะถูกสร้างใหม่ที่ logout

## 📱 การใช้งาน (Usage)

### สำหรับผู้ใช้ทั่วไป (Regular Users)
1. เปิดเว็บแอปพลิเคชัน
2. คลิก "สมัครสมาชิก" เพื่อสร้างบัญชีใหม่
3. เข้าสู่ระบบด้วยอีเมล และ รหัสผ่าน
4. ไปยังหน้าชำระเงิน
5. เลือกเครื่องดื่มและระบุจำนวน
6. สรุปใบเรียก

### สำหรับผู้ดูแลระบบ (Admin Users)
1. เข้าสู่ระบบด้วยบัญชี admin
2. ไปยังหน้า "เพิ่มเครื่องดื่ม"
3. กรอกข้อมูลเครื่องดื่มและคลิกบันทึก
4. ไปยังเมนูเพื่อดู แก้ไข หรือ ลบเครื่องดื่ม

## 📊 ส่วนประกอบหลัก (Key Components)

### Models
- **User Model**: แทนตัวผู้ใช้ในระบบ พร้อมฟีเจอร์ Authentication
- **Product Model**: แทนเครื่องดื่มที่จัดการในระบบ

### Controllers
- **AuthController**: จัดการการเข้า-ออกจากระบบ
- **ProductsController**: จัดการเครื่องดื่ม (CRUD + Search)
- **PaymentController**: จัดการการชำระเงินและใบเรียก
- **RegisterController**: จัดการการสมัครสมาชิก

### Views
- Blade templating สำหรับแสดงผล UI
- ใช้ Session เพื่อเก็บข้อมูล order

## 📝 หมายเหตุ

- ระบบนี้ใช้เพื่อการศึกษา
- สินค้าคงคลังจะลดลงโดยอัตโนมัติเมื่อมีการสั่งซื้อ
- หากสินค้าหมดสต็อก ระบบจะไม่สามารถประมวลผลคำสั่งซื้อนั้นได้

---

**ระบบจัดการเครื่องดื่มและการสั่งซื้อ** - สร้างด้วย Laravel 11
