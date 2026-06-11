# BlockChain Voting System

## Tổng quan
Hệ thống bầu cử dựa trên Laravel kết hợp cơ chế lưu trữ giao dịch/phiếu bầu vào blockchain nội bộ để đảm bảo tính toàn vẹn dữ liệu. Hỗ trợ giao diện admin để quản lý voters, candidates, elections; giao diện voter để bỏ phiếu; API cho ứng dụng client; và module explorer để kiểm tra chuỗi khối.

## Tính năng chính
- Authentication: web (session) và API (Sanctum).
- Authorization: Roles & Permissions (RBAC) — super_admin, admin, voter.
- Quản lý: Voters, Candidates, Elections (CRUD).
- Quy trình bầu cử: mở/đóng election, thêm/xóa candidate cho election.
- Voting: bỏ phiếu, lưu vote_hash, biên lai (receipt), lịch sử vote.
- Giao dịch & Blockchain: lưu giao dịch, mining metadata, explorer để xác minh chuỗi.
- Activity log: ghi lại hành động người dùng (login, create, update, delete, password change).
- Dashboard: thống kê kết quả, tổng phiếu, tỷ lệ tham gia.
- Frontend: Vite + TailwindCSS.
- Scripts: helper để khởi tạo / debug blockchain.
- API endpoints cho client (public & protected).

## Công nghệ
- PHP 8.3, Laravel 13.x
- MySQL (hoặc RDBMS tương thích)
- Vite, TailwindCSS
- Laravel Sanctum (API authentication)
- PHPUnit (testing)
- Queue (sẵn sàng dùng với Supervisor)
- Optional: Redis (cấu hình nếu cần)

## Yêu cầu hệ thống
- PHP >= 8.3
- Composer
- Node >= 18, npm
- MySQL 8+ (hoặc MariaDB tương thích)
- Git

## Cài đặt nhanh (developer)
1. Clone repository
   git clone <repo-url> && cd BlockChain
2. Cài dependencies PHP
   composer install
3. Cài dependencies JS
   npm install
4. Cấu hình môi trường
   cp .env.example .env
   php artisan key:generate
   Thiết lập DB trong .env
5. Chạy migration & seeder
   php artisan migrate
   php artisan db:seed
6. Chạy dev server & build assets
   npm run dev
   hoặc build production: npm run build
7. Start app
   php artisan serve

## Cấu trúc thư mục chính
- app/Models — Eloquent models (User, Voter, Candidate, Election, Vote, Transaction, BlockchainBlock, ActivityLog,...)
- app/Http/Controllers — Controllers (Admin, Voter, Api, Auth)
- app/Services — Business logic (AuthService, ElectionService, VoteService, BlockchainService, ActivityLogService, DashboardService, ...)
- database/migrations — Migrations
- database/seeders — Seeders
- resources/views — Blade templates (admin, voter, auth)
- routes — routes/web.php, routes/api.php
- scripts — helper scripts (init_blockchain.php, debug_blockchain.php, ...)
- public — public assets

## API (tóm tắt)
- POST /api/register — đăng ký
- POST /api/login — đăng nhập (trả token)
- POST /api/logout — đăng xuất (auth:sanctum)
- GET /api/elections — danh sách elections
- GET /api/elections/{id} — chi tiết election
- GET /api/elections/{id}/results — kết quả election
- GET /api/candidates — danh sách candidates
- POST /api/elections/{id}/vote — thực hiện vote (auth:sanctum)
- GET /api/votes/history — lịch sử (auth:sanctum)
- GET /api/blockchain — danh sách blocks (auth:sanctum)
(Tham khảo chi tiết controller trong app/Http/Controllers/Api)

## Cấu hình môi trường (gợi ý .env)
- APP_ENV=local/production
- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=...
- DB_USERNAME=...
- DB_PASSWORD=...
- SANCTUM_STATEFUL_DOMAINS=localhost

## Triển khai (tóm tắt)
1. composer install --no-dev --optimize-autoloader
2. npm ci && npm run build
3. cp .env.example .env && php artisan key:generate
4. php artisan migrate --force
5. php artisan db:seed --force (nếu cần)
6. php artisan storage:link
7. Cấu hình Supervisor cho queue workers
8. Cấu hình cron: * * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1

## Worker / Scheduler
- Worker: php artisan queue:work --sleep=3 --tries=3
- Scheduler: php artisan schedule:run (kịch bản cron hàng phút)

## Mail
Cấu hình mail trong .env (SMTP, SES, ...). Kiểm tra MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD.

## Storage
- php artisan storage:link
- Kiểm tra quyền truy cập (storage/ và bootstrap/cache)

## Testing
- php artisan test
- Thêm test vào thư mục tests/

## Tài liệu thêm
- README này tóm tắt cấu trúc và hướng dẫn cơ bản. Xem các file trong /docs và các controller để hiểu chi tiết luồng nghiệp vụ.
- Các scripts trong /scripts hỗ trợ khởi tạo và kiểm tra blockchain nội bộ.
