# Quy trình Git đầy đủ: Branch + Git add + Commit

Dưới đây là toàn bộ quy trình cho từng giai đoạn phát triển dự án. Mỗi giai đoạn gồm:
1. **Tạo branch gì** (branch name)
2. **Lệnh git add những gì** (files/folders)
3. **Commit của nó** (commit message theo Conventional Commits)

---

## Giai đoạn 1: Khởi tạo dự án
**Tạo branch gì:**
```
git checkout -b main (nếu chưa có)
```

**Lệnh git add những gì:**
```
git add composer.json package.json vite.config.js .editorconfig .gitattributes .gitignore artisan bootstrap public resources/views/layouts/app.blade.php
```

**Commit của nó:**
```
git commit -m "chore: initialize laravel project"
```

---

## Giai đoạn 2: Frontend setup
**Tạo branch gì:**
```
git checkout -b feature/frontend-setup
```

**Lệnh git add những gì:**
```
git add package.json vite.config.js
```

**Commit của nó:**
```
git commit -m "chore(frontend): add vite and tailwind configuration"
```

---

## Giai đoạn 3: Authentication (Web)
**Tạo branch gì:**
```
git checkout -b feature/authentication
```

**Lệnh git add những gì:**
```
git add app/Http/Controllers/Auth/AuthenticatedSessionController.php \
        app/Http/Requests/Auth/LoginRequest.php \
        app/Http/Requests/Auth/RegisterRequest.php \
        resources/views/auth/login.blade.php \
        routes/web.php
```

**Commit của nó:**
```
git commit -m "feat(auth): add authentication controllers and views"
```

---

## Giai đoạn 4: Authentication (API)
**Tạo branch gì:**
```
(vẫn trên feature/authentication)
```

**Lệnh git add những gì:**
```
git add app/Http/Controllers/Api/AuthController.php routes/api.php
```

**Commit của nó:**
```
git commit -m "feat(api-auth): add API auth controllers (sanctum-based)"
```

---

## Giai đoạn 5: Services (Auth + Activity Log)
**Tạo branch gì:**
```
(vẫn trên feature/authentication)
```

**Lệnh git add những gì:**
```
git add app/Services/AuthService.php app/Services/ActivityLogService.php
```

**Commit của nó:**
```
git commit -m "feat(services): introduce AuthService and ActivityLogService"
```

---

## Giai đoạn 6: Roles & Permissions (RBAC)
**Tạo branch gì:**
```
git checkout -b feature/roles-permissions
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000001_create_roles_table.php \
        database/migrations/2026_06_05_000002_create_permissions_table.php \
        database/migrations/2026_06_05_000003_create_role_user_table.php \
        database/migrations/2026_06_05_000004_create_permission_role_table.php \
        app/Models/Role.php app/Models/Permission.php \
        app/Http/Middleware/RoleMiddleware.php
```

**Commit của nó:**
```
git commit -m "feat(rbac): add roles and permissions migrations and middleware"
```

---

## Giai đoạn 7: Voter Management
**Tạo branch gì:**
```
git checkout -b feature/voter-management
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000005_create_voters_table.php \
        app/Models/Voter.php \
        app/Http/Controllers/Admin/VoterController.php \
        resources/views/admin/voters
```

**Commit của nó:**
```
git commit -m "feat(voter): add voters model, migration and admin CRUD"
```

---

## Giai đoạn 8: Candidate Management
**Tạo branch gì:**
```
git checkout -b feature/candidate-management
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000006_create_candidates_table.php \
        app/Models/Candidate.php \
        app/Http/Controllers/Admin/CandidateController.php \
        resources/views/admin/candidates
```

**Commit của nó:**
```
git commit -m "feat(candidate): add candidates model, migration and admin CRUD"
```

---

## Giai đoạn 9: Election Management
**Tạo branch gì:**
```
git checkout -b feature/election
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000007_create_elections_table.php \
        database/migrations/2026_06_05_000008_create_election_candidate_table.php \
        app/Models/Election.php app/Services/ElectionService.php \
        app/Http/Controllers/Admin/ElectionController.php \
        resources/views/admin/elections
```

**Commit của nó:**
```
git commit -m "feat(election): add elections model, migration and admin CRUD"
```

**Commit tiếp theo (vẫn trên feature/election):**

**Lệnh git add những gì:**
```
git add app/Services/ElectionService.php
```

**Commit của nó:**
```
git commit -m "feat(pivot): add election_candidate pivot and attach/detach flows"
```

---

## Giai đoạn 10: Voting System
**Tạo branch gì:**
```
git checkout -b feature/voting
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000009_create_votes_table.php \
        app/Models/Vote.php \
        app/Http/Controllers/Voter/VoteController.php \
        resources/views/voter
```

**Commit của nó:**
```
git commit -m "feat(vote): add votes migration, model and voter flow"
```

---

## Giai đoạn 11: Transactions
**Tạo branch gì:**
```
git checkout -b feature/transactions-blockchain
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000010_create_transactions_table.php \
        app/Models/Transaction.php
```

**Commit của nó:**
```
git commit -m "feat(transactions): add transactions table to support blockchain transactions"
```

---

## Giai đoạn 12: Blockchain Core
**Tạo branch gì:**
```
(vẫn trên feature/transactions-blockchain)
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000011_create_blockchain_blocks_table.php \
        app/Services/Blockchain/BlockchainService.php \
        app/Services/Blockchain/Blockchain.php \
        scripts/init_blockchain.php
```

**Commit của nó:**
```
git commit -m "feat(blockchain): add blockchain_blocks table and service"
```

---

## Giai đoạn 13: Blockchain Explorer
**Tạo branch gì:**
```
(vẫn trên feature/transactions-blockchain)
```

**Lệnh git add những gì:**
```
git add app/Http/Controllers/Admin/BlockchainExplorerController.php \
        app/Http/Controllers/Api/BlockchainController.php \
        resources/views/admin/blockchain \
        scripts/debug_blockchain.php scripts/debug_hash.php
```

**Commit của nó:**
```
git commit -m "feat(blockchain-explorer): add admin explorer UI and API"
```

---

## Giai đoạn 14: Activity Logs
**Tạo branch gì:**
```
git checkout -b feature/activity-logs
```

**Lệnh git add những gì:**
```
git add database/migrations/2026_06_05_000012_create_activity_logs_table.php
```

**Commit của nó:**
```
git commit -m "feat(activity): add activity_logs migration and service usage"
```

---

## Giai đoạn 15: Dashboard
**Tạo branch gì:**
```
(hoặc tạo feature/dashboard riêng)
```

**Lệnh git add những gì:**
```
git add app/Services/DashboardService.php \
        app/Http/Controllers/Admin/DashboardController.php \
        resources/views/admin/dashboard.blade.php
```

**Commit của nó:**
```
git commit -m "feat(dashboard): add DashboardService and admin dashboard"
```

---

## Giai đoạn 16: API Endpoints
**Tạo branch gì:**
```
git checkout -b feature/api
```

**Lệnh git add những gì:**
```
git add app/Http/Controllers/Api/ElectionController.php \
        app/Http/Controllers/Api/CandidateController.php \
        app/Http/Controllers/Api/VoteController.php
```

**Commit của nó:**
```
git commit -m "feat(api-endpoints): add API endpoints for elections/candidates/votes"
```

---

## Giai đoạn 17: UI Polish & Upload
**Tạo branch gì:**
```
git checkout -b feature/ui-polish
```

**Lệnh git add những gì:**
```
git add resources/views/components resources/js public \
        resources/views/voter/votes/receipt.blade.php
```

**Commit của nó:**
```
git commit -m "feat(ui): polish UI, add avatar uploads and receipt generation"
```

---

## Giai đoạn 18: Seeder & Validation
**Tạo branch gì:**
```
git checkout -b feature/seeders-validation
```

**Lệnh git add những gì:**
```
git add database/seeders/DatabaseSeeder.php \
        app/Http/Requests/Auth/LoginRequest.php \
        app/Http/Requests/Auth/RegisterRequest.php
```

**Commit của nó:**
```
git commit -m "chore(seeder): add DatabaseSeeder and sample data"
git commit -m "feat(validation): add Request classes for register & login"
```

---

## Giai đoạn 19: Merge vào develop
**Tạo branch gì:**
```
git checkout develop (hoặc tạo mới nếu chưa có)
```

**Lệnh git merge:**
```
git merge --no-ff feature/authentication -m "chore: merge feature/authentication into develop"
git merge --no-ff feature/roles-permissions -m "chore: merge feature/roles-permissions into develop"
git merge --no-ff feature/voter-management -m "chore: merge feature/voter-management into develop"
git merge --no-ff feature/candidate-management -m "chore: merge feature/candidate-management into develop"
git merge --no-ff feature/election -m "chore: merge feature/election into develop"
git merge --no-ff feature/voting -m "chore: merge feature/voting into develop"
git merge --no-ff feature/transactions-blockchain -m "chore: merge feature/transactions-blockchain into develop"
git merge --no-ff feature/activity-logs -m "chore: merge feature/activity-logs into develop"
git merge --no-ff feature/dashboard -m "chore: merge feature/dashboard into develop"
git merge --no-ff feature/api -m "chore: merge feature/api into develop"
git merge --no-ff feature/ui-polish -m "chore: merge feature/ui-polish into develop"
```

---

## Giai đoạn 20: Release Preparation
**Tạo branch gì:**
```
git checkout -b release/v1.0.0
```

**Lệnh git add những gì:**
```
git add README.md CHANGELOG.md DEPLOYMENT.md CONTRIBUTING.md RELEASE_NOTES.md .gitignore scripts/recreate-history.sh commits-detailed.md git-add-list.md git-workflow-complete.md
```

**Commit của nó:**
```
git commit -m "docs: finalize documentation, changelog and deployment notes"
```

---

## Giai đoạn 21: Tag & Merge vào main
**Merge vào main:**
```
git checkout main
git merge --no-ff release/v1.0.0 -m "chore(release): release v1.0.0"
git tag -a v1.0.0 -m "v1.0.0"
```

---

## Tóm tắt
- Tổng cộng: **20+ branches feature**, **30+ commits**, **1 release branch**, **1 main branch**, **1 develop branch**.
- Mỗi feature branch chứa 1-3 commit logic liên quan.
- Sử dụng `git merge --no-ff` để giữ lịch sử trace.
- Tag `v1.0.0` được tạo khi merge vào main.
- Bạn có thể push tất cả branches/tags lên remote sau khi hoàn tất.