## 🛠️ Cách cài đặt và chạy dự án  

1. Clone project về máy:  
   ```bash
   git clone https://github.com...
   cd ...
2. Cài đặt package:
   ```bash
    composer install
    npm install
    npm run dev
3. Tạo file .env:
   ```bash
   cp .env.example .env
4. Generate key:
   ```bash
   php artisan key:generate
5. Tạo database trong MySQL, sau đó cấu hình trong file .env:
   ```makefile
    DB_DATABASE=  
    DB_USERNAME=root  
    DB_PASSWORD=
6. Chạy migration:
   ```bash
   php artisan migrate
7. Khởi động server:
   ```bash
   php artisan serve
# 👨‍💻 Thành viên
- Trần Nguyễn Thuỵ Nhân
