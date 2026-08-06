# Buổi 8: Database Query & Thiết kế CSDL trong Laravel

## Cấu trúc dự án

```
Bài 15/
├── .env                          # Cấu hình kết nối database
├── app/
│   └── Models/
│       ├── Category.php           # Model Category
│       └── Product.php            # Model Product
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_categories_table.php
│   │   └── 2024_01_01_000001_create_products_table.php
│   └── seeders/
│       ├── CategorySeeder.php     # Seed dữ liệu categories
│       ├── ProductSeeder.php      # Seed dữ liệu products
│       └── DatabaseSeeder.php     # Gọi các seeder
└── README.md                      # File này
```

## Hướng dẫn sử dụng

### 1. Cấu hình Database (.env)

Chỉnh sửa file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cse485_laravel
DB_USERNAME=root
DB_PASSWORD=
```

**Bước thực hành:**
- Mở phpMyAdmin
- Tạo database mới: `cse485_laravel`
- Hoặc chạy: `CREATE DATABASE cse485_laravel;`

### 2. Chạy Migrations

Tạo bảng categories và products:

```bash
php artisan migrate
```

**Kiểm tra:**
```bash
php artisan migrate:status
php artisan db:show
```

**Nếu cấu hình cache bị cũ:**
```bash
php artisan config:clear
```

**Nếu cần rollback:**
```bash
php artisan migrate:rollback      # Quay lại step trước
php artisan migrate:fresh         # Xóa hết bảng rồi migrate lại
```

### 3. Chạy Seeders

Seed dữ liệu mẫu vào database:

```bash
php artisan db:seed
```

**Hoặc một lệnh:**
```bash
php artisan migrate:fresh --seed
```

### 4. Kiểm tra dữ liệu

Dùng tinker:
```bash
php artisan tinker
```

Trong tinker:
```php
>>> \App\Models\Category::count()
>>> \App\Models\Category::all()
>>> \App\Models\Product::count()
>>> \App\Models\Product::limit(5)->get()
```

Hoặc dùng phpMyAdmin để xem các bảng.

## Quan hệ Database

```
categories                      products
┌──────────────┐               ┌─────────────────────┐
│ id (PK)      │◄─────┐        │ id (PK)             │
│ name         │      │        │ category_id (FK)    │──► categories.id
│ description  │      └────────│ name                │
│ timestamps   │               │ price               │
└──────────────┘               │ description         │
                               │ timestamps          │
                               └─────────────────────┘

Một Category có nhiều Product (1:n)
Một Product thuộc một Category (n:1)
```

## Thứ tự chạy

1. **Migrations** (tạo bảng):
   - Chạy `categories` trước (vì `products` phụ thuộc vào nó)
   - File tên có timestamp quyết định thứ tự

2. **Seeders** (insert dữ liệu):
   - `CategorySeeder` chạy trước
   - `ProductSeeder` chạy sau (để có category để gắn vào product)
   - `DatabaseSeeder` điều phối cả hai

## Lỗi thường gặp

| Lỗi | Cách xử |
|-----|---------|
| `SQLSTATE[HY000] [1049]` | Sai tên DB trong `.env` hoặc database chưa tạo |
| `Cannot add foreign key` | Chạy migrations theo thứ tự (categories trước) |
| `Base table or view already exists` | Database chưa clean, chạy `php artisan migrate:fresh` |
| Faker không có locale `vi_VN` | Cài đủ faker hoặc đổi sang `en_US` |
| `Add fillable` mass assignment | Kiểm tra `$fillable` trong Model |

## File mô tả

- **migrations/**: Xác định schema của bảng
- **models/**: Đại diện cho bảng trong PHP code
- **seeders/**: Sinh dữ liệu mẫu
- **.env**: Cấu hình kết nối database (riêng mỗi máy)

---

**CSE485 – Ebook Backend PHP & Laravel | Buổi 8/12**

Xem thêm: [Phiếu 08](./worksheets/phieu-08-migration-seeder.md)
