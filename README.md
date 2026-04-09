# Dự Án Quản Lý Khóa Học Laravel

Đây là một ứng dụng web được xây dựng bằng Laravel để quản lý khóa học, học sinh, bài học và đăng ký.

## Yêu Cầu Hệ Thống

- PHP >= 8.1
- Composer
- Node.js >= 16
- NPM
- MySQL hoặc cơ sở dữ liệu tương thích

## Cài Đặt

1. **Clone repository:**
   ```bash
   git clone <repository-url>
   cd chuong3_final
   ```

2. **Cài đặt dependencies PHP:**
   ```bash
   composer install
   ```

3. **Cài đặt dependencies JavaScript:**
   ```bash
   npm install
   ```

4. **Sao chép file cấu hình môi trường:**
   ```bash
   cp .env.example .env
   ```

5. **Tạo application key:**
   ```bash
   php artisan key:generate
   ```

6. **Cấu hình cơ sở dữ liệu:**
   - Mở file `.env` và cập nhật thông tin cơ sở dữ liệu:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_database_name
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

7. **Chạy migrations:**
   ```bash
   php artisan migrate
   ```

8. **Chạy seeders (tùy chọn, để tạo dữ liệu mẫu):**
   ```bash
   php artisan db:seed
   ```

9. **Build assets:**
   ```bash
   npm run build
   ```
   Hoặc để development:
   ```bash
   npm run dev
   ```

## Chạy Ứng Dụng

1. **Khởi động server:**
   ```bash
   php artisan serve
   ```

2. **Truy cập ứng dụng:**
   Mở trình duyệt và truy cập: `http://localhost:8000`

## Cấu Trúc Dự Án

- `app/Models/`: Các model Eloquent (Course, Student, Lesson, Enrollment, User)
- `app/Http/Controllers/`: Controllers xử lý logic
- `database/migrations/`: Migrations tạo bảng cơ sở dữ liệu
- `resources/views/`: Templates Blade
- `routes/web.php`: Định tuyến web

## Tính Năng

- Quản lý khóa học
- Quản lý học sinh
- Quản lý bài học
- Quản lý đăng ký khóa học
- Dashboard quản trị

## Phát Triển

- Để chạy tests: `php artisan test`
- Để format code: `./vendor/bin/pint`
- Để chạy linter: `./vendor/bin/pint --test`

## Đóng Góp

Nếu bạn muốn đóng góp, vui lòng tạo pull request hoặc issue trên repository.

## Giấy Phép

Dự án này sử dụng giấy phép MIT.
