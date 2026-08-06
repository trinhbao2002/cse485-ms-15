# HƯỚNG DẪN NHANH - Buổi 8

## Files đã tạo

```
✓ .env                          (Cấu hình MySQL)
✓ app/Models/Category.php       (Model Category)
✓ app/Models/Product.php        (Model Product)
✓ database/migrations/2024_01_01_000000_create_categories_table.php
✓ database/migrations/2024_01_01_000001_create_products_table.php
✓ database/seeders/CategorySeeder.php
✓ database/seeders/ProductSeeder.php
✓ database/seeders/DatabaseSeeder.php
✓ README.md
```

## Các bước thực hiện (5 phút)

### Bước 1: Tạo Database
```bash
# Mở phpMyAdmin hoặc MySQL CLI
CREATE DATABASE cse485_laravel;
```

### Bước 2: Cấu hình .env
Kiểm tra `.env` có:
```
DB_DATABASE=cse485_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 3: Chạy Migrations
```bash
php artisan config:clear
php artisan migrate
```

### Bước 4: Chạy Seeders
```bash
php artisan db:seed
# Hoặc: php artisan migrate:fresh --seed
```

### Bước 5: Kiểm tra
```bash
php artisan tinker
>>> \App\Models\Category::count()    # Should show 4
>>> \App\Models\Product::count()     # Should show 20
```

## Lệnh hữu ích

```bash
# Xem trạng thái migrations
php artisan migrate:status

# Quay lại version trước
php artisan migrate:rollback

# Xóa toàn bộ + migrate + seed lại
php artisan migrate:fresh --seed

# Xem thông tin database
php artisan db:show

# Chạy tinker (interactive shell)
php artisan tinker
```

## Dữ liệu được seed

**Categories (4 loại):**
- Laptop
- Chuot
- Ban phim
- Man hinh

**Products (20 sản phẩm):**
- Được random gắn vào các categories
- SKU theo format: FZ-## + 2 ký tự ngẫu nhiên
- Price: 100,000 - 9,000,000 VND

## Ảnh chụp sau khi chạy

Sau `php artisan db:seed`, dùng phpMyAdmin kiểm tra:

**categories table:**
```
id | name      | description        | created_at          | updated_at
1  | Laptop    | May tinh xach tay | 2024-...            | 2024-...
2  | Chuot     | Chuot may tinh   | 2024-...            | 2024-...
...
```

**products table:**
```
id | category_id | sku    | name              | price      | qty | description       | created_at | updated_at
1  | 2           | FZ-01AB| words word word  | 5500000   | 8   | sentence...     | 2024-...  | 2024-...
2  | 1           | FZ-02CD| words word word  | 2300000   | 12  | sentence...     | 2024-...  | 2024-...
...
```

---

**Cần giúp?** Xem chi tiết trong `README.md`
