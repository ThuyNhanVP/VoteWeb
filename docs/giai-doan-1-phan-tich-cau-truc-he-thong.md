# GIAI ĐOẠN 1: PHÂN TÍCH CẤU TRÚC HỆ THỐNG

## 1. Thông tin dự án hiện tại

### Đường dẫn dự án

```text
d:\laragon\www\BlockChain
```

### Framework

Dự án hiện tại là Laravel skeleton với cấu hình:

```json
{
  "php": "^8.3",
  "laravel/framework": "^13.8"
}
```

### Các package hiện có

Đường dẫn: `composer.json`

```json
"require": {
    "php": "^8.3",
    "laravel/framework": "^13.8",
    "laravel/tinker": "^3.0"
}
```

Hiện tại chưa có Laravel Breeze, chưa có package QR Code, chưa có package hỗ trợ API token như Sanctum.

---

## 2. Cấu trúc source code hiện tại

### 2.1. Thư mục app

Đường dẫn: `app/`

```text
app/
├── Http/
│   └── Controllers/
├── Models/
│   └── User.php
└── Providers/
    └── AppServiceProvider.php
```

Nhận xét:

- Chưa có controller nghiệp vụ.
- Chưa có service layer.
- Chưa có middleware role/permission.
- Chưa có blockchain module.
- Chưa có request validation.
- Chưa có policy/authorization.
- Chưa có activity log.

---

### 2.2. User Model hiện tại

Đường dẫn: `app/Models/User.php`

```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

Nhận xét:

- Model `User` mới ở mức mặc định.
- Chưa có quan hệ với roles, permissions, voter profile, activity logs, votes.
- Chưa có enum/cast cho trạng thái.
- Chưa có accessor/mutator ngoài cast password mặc định.
- Chưa implement email verification contract.
- Chưa có field OTP.

---

### 2.3. Provider hiện tại

Đường dẫn: `app/Providers/AppServiceProvider.php`

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
```

Nhận xét:

- Chưa bind service interface/implementation.
- Chưa cấu hình View Composer.
- Chưa cấu hình model strict mode.
- Chưa đăng ký singleton cho BlockchainService.

---

### 2.4. Bootstrap cấu hình application

Đường dẫn: `bootstrap/app.php`

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
```

Nhận xét:

- Chưa khai báo `routes/api.php`.
- Chưa alias middleware `role`, `permission`, `verified.otp`.
- Chưa cấu hình rate limit middleware riêng cho vote/API.
- Chưa có CSRF exception tùy chỉnh.
- Chưa có security middleware bổ sung.

---

### 2.5. Web routes hiện tại

Đường dẫn: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
```

Nhận xét:

- Chưa có route authentication.
- Chưa có dashboard.
- Chưa có route CRUD voter/candidate/election.
- Chưa có route vote.
- Chưa có route blockchain explorer.
- Chưa có route report/export.

---

### 2.6. API routes hiện tại

Đường dẫn cần có: `routes/api.php`

Trạng thái hiện tại:

```text
File chưa tồn tại.
```

Nhận xét:

- Cần tạo mới `routes/api.php`.
- Cần cấu hình trong `bootstrap/app.php`.
- Cần xây dựng API REST chuẩn JSON cho authentication, election, candidate, vote, blockchain.

---

### 2.7. Database hiện tại

Đường dẫn: `database/`

```text
database/
├── .gitignore
├── factories/
│   └── UserFactory.php
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   └── 0001_01_01_000002_create_jobs_table.php
└── seeders/
    └── DatabaseSeeder.php
```

Nhận xét:

- Mới có migration mặc định cho users/cache/jobs.
- Chưa có bảng roles.
- Chưa có bảng permissions.
- Chưa có bảng role_user.
- Chưa có bảng permission_role.
- Chưa có bảng voters.
- Chưa có bảng candidates.
- Chưa có bảng elections.
- Chưa có bảng election_candidate.
- Chưa có bảng votes.
- Chưa có bảng transactions.
- Chưa có bảng blockchain_blocks.
- Chưa có bảng activity_logs.
- Chưa có factory/seeder nghiệp vụ.

---

## 3. Phân tích yêu cầu nghiệp vụ

Hệ thống bỏ phiếu điện tử ứng dụng blockchain cần chia thành các module chính:

```text
Authentication Module
Authorization Module
Voter Management Module
Candidate Management Module
Election Management Module
Vote Module
Blockchain Module
QR Lookup Module
Dashboard Module
Report Module
Activity Log Module
REST API Module
Testing Module
```

---

## 4. Kiến trúc tổng thể đề xuất

### 4.1. Mô hình kiến trúc

Áp dụng Laravel MVC kết hợp Service Layer:

```text
Route
  ↓
Middleware
  ↓
Controller
  ↓
Form Request Validation
  ↓
Service Layer
  ↓
Model / Repository-like Query
  ↓
Database
```

Riêng bỏ phiếu:

```text
VoteController
  ↓
VoteRequest
  ↓
VoteService
  ↓
TransactionService
  ↓
BlockchainService
  ↓
Blockchain PHP Module
  ↓
votes / transactions / blockchain_blocks
```

---

### 4.2. Nguyên tắc SOLID áp dụng

#### Single Responsibility Principle

- Controller chỉ nhận request và trả response/view.
- FormRequest chỉ validate.
- Service xử lý nghiệp vụ.
- Blockchain classes chỉ xử lý block/hash/mining/verify.
- Model chỉ định nghĩa quan hệ, cast, accessor/mutator.

#### Open/Closed Principle

- BlockchainService có thể mở rộng difficulty, hashing strategy mà không sửa controller.
- ReportService có thể thêm loại report mới.

#### Liskov Substitution Principle

- Service contract có thể được thay thế bằng implementation khác trong tương lai.

#### Interface Segregation Principle

- Tách service theo nghiệp vụ: VoteService, BlockchainService, ElectionService.

#### Dependency Inversion Principle

- Controller phụ thuộc service abstraction hoặc concrete service được inject qua constructor/method injection.

---

## 5. Phân quyền hệ thống

### 5.1. Role

Cần có 3 role chính:

| Role | Mô tả |
|---|---|
| super_admin | Toàn quyền hệ thống |
| admin | Quản lý ứng viên, cuộc bầu cử, theo dõi kết quả |
| voter | Đăng nhập, bỏ phiếu, xem lịch sử bỏ phiếu |

---

### 5.2. Permission

Danh sách permission đề xuất:

| Permission | Mô tả |
|---|---|
| dashboard.view | Xem dashboard |
| users.manage | Quản lý tài khoản |
| admins.manage | Quản lý admin |
| voters.view | Xem cử tri |
| voters.create | Tạo cử tri |
| voters.update | Cập nhật cử tri |
| voters.delete | Xóa cử tri |
| candidates.view | Xem ứng viên |
| candidates.create | Tạo ứng viên |
| candidates.update | Cập nhật ứng viên |
| candidates.delete | Xóa ứng viên |
| elections.view | Xem cuộc bầu cử |
| elections.create | Tạo cuộc bầu cử |
| elections.update | Cập nhật cuộc bầu cử |
| elections.delete | Xóa cuộc bầu cử |
| votes.cast | Bỏ phiếu |
| votes.history | Xem lịch sử bỏ phiếu |
| results.view | Theo dõi kết quả |
| blockchain.view | Xem blockchain |
| blockchain.verify | Kiểm tra blockchain |
| reports.export | Xuất báo cáo |

---

## 6. Thiết kế database đề xuất

### 6.1. users

Mục đích:

- Lưu tài khoản đăng nhập cho super admin, admin, voter.

Fields đề xuất:

```text
id
name
email
email_verified_at
password
otp_code
otp_expires_at
otp_verified_at
status
remember_token
created_at
updated_at
```

---

### 6.2. roles

```text
id
name
display_name
description
created_at
updated_at
```

---

### 6.3. permissions

```text
id
name
display_name
description
created_at
updated_at
```

---

### 6.4. role_user

```text
id
role_id
user_id
created_at
updated_at
```

---

### 6.5. permission_role

```text
id
permission_id
role_id
created_at
updated_at
```

---

### 6.6. voters

```text
id
user_id
voter_code
full_name
email
phone
birthday
address
avatar
status
created_at
updated_at
```

---

### 6.7. candidates

```text
id
candidate_code
full_name
avatar
party_name
description
manifesto
created_at
updated_at
```

---

### 6.8. elections

```text
id
title
description
start_date
end_date
status
created_by
created_at
updated_at
```

Trạng thái:

```text
draft
open
closed
```

---

### 6.9. election_candidate

```text
id
election_id
candidate_id
created_at
updated_at
```

---

### 6.10. votes

```text
id
election_id
candidate_id
voter_id
user_id
vote_hash
voted_at
created_at
updated_at
```

Ràng buộc quan trọng:

```text
unique(election_id, voter_id)
```

Đảm bảo 1 cử tri chỉ được bỏ phiếu 1 lần trong 1 cuộc bầu cử.

---

### 6.11. transactions

```text
id
transaction_code
vote_id
election_id
candidate_id
voter_hash
block_hash
qr_code
status
created_at
updated_at
```

---

### 6.12. blockchain_blocks

```text
id
index
timestamp
election_id
voter_hash
candidate_id
previous_hash
nonce
hash
difficulty
mining_time
created_at
updated_at
```

---

### 6.13. activity_logs

```text
id
user_id
action
module
description
ip_address
user_agent
payload
created_at
updated_at
```

---

## 7. Blockchain Module

### 7.1. Đường dẫn bắt buộc

```text
app/Services/Blockchain/Block.php
app/Services/Blockchain/Blockchain.php
app/Services/Blockchain/BlockchainService.php
```

---

### 7.2. Cấu trúc block

```text
index
timestamp
election_id
voter_hash
candidate_id
previous_hash
nonce
hash
```

Bổ sung để đáp ứng mining:

```text
difficulty
mining_time
```

---

### 7.3. Hashing

Sử dụng SHA256:

```php
hash('sha256', $data);
```

---

### 7.4. Proof of Work

Difficulty:

```text
0000
```

Quy tắc:

- Tự động tăng nonce.
- Hash phải bắt đầu bằng `0000`.
- Ghi nhận mining time.
- Lưu block vào bảng `blockchain_blocks`.

---

### 7.5. Verify chain

Hàm:

```php
verifyChain(): bool
```

Kiểm tra:

- Hash hiện tại có đúng với dữ liệu block không.
- Hash có đạt difficulty không.
- `previous_hash` của block hiện tại có bằng hash block trước không.
- Block không bị chỉnh sửa.

---

## 8. Luồng bỏ phiếu

### 8.1. Điều kiện

- User đã đăng nhập.
- User có role `voter`.
- Cử tri đã xác thực email/OTP.
- Election đang ở trạng thái `open`.
- Thời gian hiện tại nằm trong `start_date` và `end_date`.
- Candidate thuộc election.
- Voter chưa bỏ phiếu trong election đó.

---

### 8.2. Quy trình xử lý

```text
1. Voter chọn cuộc bầu cử
2. Voter chọn ứng viên
3. Hệ thống validate quyền và điều kiện bỏ phiếu
4. Tạo voter_hash bằng SHA256
5. Tạo vote
6. Tạo blockchain block
7. Mine block với difficulty 0000
8. Lưu block vào blockchain_blocks
9. Tạo transaction
10. Sinh QR code chứa transaction_id và block_hash
11. Trả biên nhận bỏ phiếu cho voter
```

---

## 9. API REST đề xuất

### 9.1. Authentication API

```text
POST /api/register
POST /api/login
POST /api/logout
POST /api/forgot-password
POST /api/reset-password
POST /api/email/otp/send
POST /api/email/otp/verify
GET  /api/user
```

---

### 9.2. Election API

```text
GET    /api/elections
GET    /api/elections/{election}
POST   /api/elections
PUT    /api/elections/{election}
DELETE /api/elections/{election}
```

---

### 9.3. Candidate API

```text
GET    /api/candidates
GET    /api/candidates/{candidate}
POST   /api/candidates
PUT    /api/candidates/{candidate}
DELETE /api/candidates/{candidate}
```

---

### 9.4. Vote API

```text
GET  /api/votes/history
POST /api/elections/{election}/vote
GET  /api/votes/lookup/{transactionCode}
```

---

### 9.5. Blockchain API

```text
GET /api/blockchain
GET /api/blockchain/{block}
GET /api/blockchain/{block}/verify
GET /api/blockchain/verify-chain
```

---

## 10. Web route đề xuất

### 10.1. Public

```text
GET /
GET /receipt/{transactionCode}
```

---

### 10.2. Auth

```text
GET /dashboard
GET /profile
POST /logout
```

---

### 10.3. Super Admin

```text
/admin/users
/admin/admins
/admin/voters
/admin/candidates
/admin/elections
/admin/blockchain
/admin/reports
```

---

### 10.4. Admin

```text
/admin/candidates
/admin/elections
/admin/results
```

---

### 10.5. Voter

```text
/voter/elections
/voter/elections/{election}
POST /voter/elections/{election}/vote
/voter/votes/history
```

---

## 11. Controllers cần tạo

### Authentication

```text
app/Http/Controllers/Auth/RegisteredUserController.php
app/Http/Controllers/Auth/AuthenticatedSessionController.php
app/Http/Controllers/Auth/PasswordResetLinkController.php
app/Http/Controllers/Auth/NewPasswordController.php
app/Http/Controllers/Auth/EmailOtpController.php
```

### Admin

```text
app/Http/Controllers/Admin/DashboardController.php
app/Http/Controllers/Admin/UserController.php
app/Http/Controllers/Admin/AdminController.php
app/Http/Controllers/Admin/VoterController.php
app/Http/Controllers/Admin/CandidateController.php
app/Http/Controllers/Admin/ElectionController.php
app/Http/Controllers/Admin/ResultController.php
app/Http/Controllers/Admin/BlockchainExplorerController.php
app/Http/Controllers/Admin/ReportController.php
```

### Voter

```text
app/Http/Controllers/Voter/VoteController.php
app/Http/Controllers/Voter/VoteHistoryController.php
```

### API

```text
app/Http/Controllers/Api/AuthController.php
app/Http/Controllers/Api/ElectionController.php
app/Http/Controllers/Api/CandidateController.php
app/Http/Controllers/Api/VoteController.php
app/Http/Controllers/Api/BlockchainController.php
```

---

## 12. Form Request Validation cần tạo

```text
app/Http/Requests/Auth/LoginRequest.php
app/Http/Requests/Auth/RegisterRequest.php
app/Http/Requests/Admin/VoterRequest.php
app/Http/Requests/Admin/CandidateRequest.php
app/Http/Requests/Admin/ElectionRequest.php
app/Http/Requests/Vote/CastVoteRequest.php
app/Http/Requests/Api/LoginApiRequest.php
app/Http/Requests/Api/RegisterApiRequest.php
```

---

## 13. Services cần tạo

```text
app/Services/UserService.php
app/Services/AuthService.php
app/Services/OtpService.php
app/Services/VoterService.php
app/Services/CandidateService.php
app/Services/ElectionService.php
app/Services/VoteService.php
app/Services/TransactionService.php
app/Services/ReportService.php
app/Services/DashboardService.php
app/Services/ActivityLogService.php
app/Services/Blockchain/Block.php
app/Services/Blockchain/Blockchain.php
app/Services/Blockchain/BlockchainService.php
```

---

## 14. Models cần tạo/cập nhật

```text
app/Models/User.php
app/Models/Role.php
app/Models/Permission.php
app/Models/Voter.php
app/Models/Candidate.php
app/Models/Election.php
app/Models/Vote.php
app/Models/Transaction.php
app/Models/BlockchainBlock.php
app/Models/ActivityLog.php
```

---

## 15. Middleware cần tạo

```text
app/Http/Middleware/RoleMiddleware.php
app/Http/Middleware/PermissionMiddleware.php
app/Http/Middleware/EnsureOtpVerified.php
```

Cần đăng ký alias trong:

```text
bootstrap/app.php
```

---

## 16. Views cần tạo

```text
resources/views/layouts/app.blade.php
resources/views/layouts/guest.blade.php
resources/views/components/sidebar.blade.php
resources/views/components/navbar.blade.php

resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
resources/views/auth/forgot-password.blade.php
resources/views/auth/reset-password.blade.php
resources/views/auth/verify-otp.blade.php

resources/views/admin/dashboard.blade.php
resources/views/admin/users/index.blade.php
resources/views/admin/users/create.blade.php
resources/views/admin/users/edit.blade.php
resources/views/admin/voters/index.blade.php
resources/views/admin/voters/create.blade.php
resources/views/admin/voters/edit.blade.php
resources/views/admin/candidates/index.blade.php
resources/views/admin/candidates/create.blade.php
resources/views/admin/candidates/edit.blade.php
resources/views/admin/elections/index.blade.php
resources/views/admin/elections/create.blade.php
resources/views/admin/elections/edit.blade.php
resources/views/admin/elections/show.blade.php
resources/views/admin/blockchain/index.blade.php
resources/views/admin/blockchain/show.blade.php
resources/views/admin/reports/index.blade.php

resources/views/voter/elections/index.blade.php
resources/views/voter/elections/show.blade.php
resources/views/voter/votes/history.blade.php
resources/views/voter/votes/receipt.blade.php
```

---

## 17. Testing cần tạo

```text
tests/Unit/Blockchain/BlockTest.php
tests/Unit/Blockchain/BlockchainTest.php
tests/Feature/Auth/LoginTest.php
tests/Feature/Admin/VoterManagementTest.php
tests/Feature/Admin/CandidateManagementTest.php
tests/Feature/Admin/ElectionManagementTest.php
tests/Feature/Vote/CastVoteTest.php
tests/Feature/Blockchain/BlockchainExplorerTest.php
tests/Feature/Api/AuthApiTest.php
tests/Feature/Api/VoteApiTest.php
```

---

## 18. Package cần bổ sung

Để đáp ứng yêu cầu đầy đủ, đề xuất bổ sung:

```text
laravel/breeze
laravel/sanctum
simplesoftwareio/simple-qrcode
```

### Mục đích

| Package | Mục đích |
|---|---|
| laravel/breeze | Login, register, logout, forgot password, reset password |
| laravel/sanctum | API token authentication |
| simplesoftwareio/simple-qrcode | Sinh QR code cho transaction/block hash |

Nếu không dùng package QR ngoài, có thể tạo QR bằng API nội bộ hoặc SVG thủ công, nhưng không khuyến nghị vì yêu cầu chạy thực tế.

---

## 19. Cấu trúc thư mục hoàn chỉnh đề xuất

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Api/
│   │   ├── Auth/
│   │   └── Voter/
│   ├── Middleware/
│   └── Requests/
│       ├── Admin/
│       ├── Api/
│       ├── Auth/
│       └── Vote/
├── Models/
├── Providers/
└── Services/
    └── Blockchain/

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/
    ├── admin/
    ├── auth/
    ├── components/
    ├── layouts/
    └── voter/

routes/
├── web.php
├── api.php
└── console.php

tests/
├── Feature/
└── Unit/
```

---

## 20. Kế hoạch triển khai 10 giai đoạn

### Giai đoạn 1: Phân tích cấu trúc hệ thống

Trạng thái: Hoàn thành.

Kết quả:

```text
docs/giai-doan-1-phan-tich-cau-truc-he-thong.md
```

---

### Giai đoạn 2: Sinh Database Migration

Cần tạo/cập nhật:

```text
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/2026_06_05_000001_create_roles_table.php
database/migrations/2026_06_05_000002_create_permissions_table.php
database/migrations/2026_06_05_000003_create_role_user_table.php
database/migrations/2026_06_05_000004_create_permission_role_table.php
database/migrations/2026_06_05_000005_create_voters_table.php
database/migrations/2026_06_05_000006_create_candidates_table.php
database/migrations/2026_06_05_000007_create_elections_table.php
database/migrations/2026_06_05_000008_create_election_candidate_table.php
database/migrations/2026_06_05_000009_create_votes_table.php
database/migrations/2026_06_05_000010_create_transactions_table.php
database/migrations/2026_06_05_000011_create_blockchain_blocks_table.php
database/migrations/2026_06_05_000012_create_activity_logs_table.php
```

---

### Giai đoạn 3: Sinh Models

Cần tạo/cập nhật:

```text
app/Models/User.php
app/Models/Role.php
app/Models/Permission.php
app/Models/Voter.php
app/Models/Candidate.php
app/Models/Election.php
app/Models/Vote.php
app/Models/Transaction.php
app/Models/BlockchainBlock.php
app/Models/ActivityLog.php
database/factories/*.php
database/seeders/*.php
```

---

### Giai đoạn 4: Sinh Blockchain Module

Cần tạo:

```text
app/Services/Blockchain/Block.php
app/Services/Blockchain/Blockchain.php
app/Services/Blockchain/BlockchainService.php
```

---

### Giai đoạn 5: Sinh Services

Cần tạo:

```text
app/Services/AuthService.php
app/Services/OtpService.php
app/Services/UserService.php
app/Services/VoterService.php
app/Services/CandidateService.php
app/Services/ElectionService.php
app/Services/VoteService.php
app/Services/TransactionService.php
app/Services/DashboardService.php
app/Services/ReportService.php
app/Services/ActivityLogService.php
```

---

### Giai đoạn 6: Sinh Controllers

Cần tạo:

```text
app/Http/Controllers/Auth/*
app/Http/Controllers/Admin/*
app/Http/Controllers/Voter/*
app/Http/Controllers/Api/*
app/Http/Requests/*
app/Http/Middleware/*
```

---

### Giai đoạn 7: Sinh Routes

Cần tạo/cập nhật:

```text
routes/web.php
routes/api.php
bootstrap/app.php
```

---

### Giai đoạn 8: Sinh Views

Cần tạo:

```text
resources/views/layouts/*
resources/views/components/*
resources/views/auth/*
resources/views/admin/*
resources/views/voter/*
```

---

### Giai đoạn 9: Sinh Dashboard

Cần hoàn thiện:

```text
resources/views/admin/dashboard.blade.php
app/Services/DashboardService.php
app/Http/Controllers/Admin/DashboardController.php
```

Bao gồm:

- Tổng cử tri.
- Tổng ứng viên.
- Tổng phiếu.
- Tỷ lệ tham gia.
- Chart.js kết quả theo ứng viên.
- Chart.js tỷ lệ tham gia.
- Chart.js thống kê theo ngày.

---

### Giai đoạn 10: Hoàn thiện dự án

Cần thực hiện:

```text
composer require laravel/breeze laravel/sanctum simplesoftwareio/simple-qrcode
php artisan breeze:install blade
php artisan migrate:fresh --seed
php artisan test
npm install
npm run build
```

Bổ sung:

- Security middleware.
- API JSON response chuẩn.
- Tests.
- Export report.
- Activity logs.
- Final verification.

---

## 21. Rủi ro kỹ thuật và hướng xử lý

### 21.1. Laravel 13 còn mới

Dự án đang dùng Laravel 13.8. Một số package có thể chưa hỗ trợ đầy đủ.

Hướng xử lý:

- Ưu tiên code native Laravel.
- Chỉ dùng package thật sự cần thiết.
- Nếu Breeze/Sanctum chưa tương thích Laravel 13, cần thay bằng auth implementation thủ công tương đương Breeze.

---

### 21.2. API route chưa được cấu hình

`routes/api.php` chưa tồn tại và `bootstrap/app.php` chưa khai báo api route.

Hướng xử lý:

- Tạo `routes/api.php`.
- Cập nhật `bootstrap/app.php`:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

---

### 21.3. Blockchain tự xây dựng bằng PHP

Yêu cầu không dùng blockchain giả lập.

Hướng xử lý:

- Tự xây class `Block`, `Blockchain`, `BlockchainService`.
- Tính hash bằng SHA256.
- Mining bằng Proof of Work difficulty `0000`.
- Lưu chain vào database.
- Verify lại toàn bộ chain từ database.

---

### 21.4. Bảo mật vote

Rủi ro:

- Vote trùng.
- Sửa block.
- Sửa transaction.
- Lộ thông tin voter.

Hướng xử lý:

- Unique index `election_id + voter_id`.
- Dùng database transaction.
- Hash voter bằng SHA256.
- Không lưu dữ liệu voter nhạy cảm trong block.
- Verify block bằng hash và previous_hash.
- Rate limit endpoint vote.
- CSRF cho web form.
- Auth middleware cho vote route.

---

## 22. Kết luận giai đoạn 1

Dự án hiện tại là Laravel skeleton rất tối giản, chưa có các thành phần nghiệp vụ. Để xây dựng hệ thống bỏ phiếu điện tử ứng dụng blockchain hoàn chỉnh, cần triển khai tuần tự theo 10 giai đoạn.

Giai đoạn tiếp theo là:

```text
GIAI ĐOẠN 2: SINH DATABASE MIGRATION
```

Trong giai đoạn 2 cần tạo đầy đủ migration cho:

```text
users
roles
permissions
role_user
permission_role
voters
candidates
elections
election_candidate
votes
transactions
blockchain_blocks
activity_logs
```
