#!/usr/bin/env bash
# Script tái tạo lịch sử Git theo kế hoạch đã lên.
# Chạy trên Git Bash hoặc WSL (không chạy trực tiếp trên cmd.exe do khác biệt về cú pháp).
# Lưu ý: Script này sẽ khởi tạo repository mới và tạo nhiều commit/branch.
# Sao lưu thư mục hiện tại trước khi chạy nếu cần.

set -euo pipefail

# Tên remote nếu muốn push sau này (để an toàn, không push tự động)
REMOTE_NAME="origin"
REMOTE_URL=""

# 1) Init repo and base commit
git init
git checkout -b main

# Add base project files (composer, package, config, bootstrap, artisan, public, resources minimal)
git add composer.json package.json vite.config.js .editorconfig .gitattributes .gitignore artisan bootstrap public resources/views/layouts resources/views/auth
git commit -m "chore: initialize Laravel project"

# 2) Frontend setup
git checkout -b feature/frontend-setup
git add package.json vite.config.js
git commit -m "chore(frontend): add vite and tailwind configuration"
git checkout main
git branch -D feature/frontend-setup || true

# 3) Authentication (web + api) and services
git checkout -b feature/authentication
git add app/Http/Controllers/Auth/AuthenticatedSessionController.php app/Http/Requests/Auth/LoginRequest.php app/Http/Requests/Auth/RegisterRequest.php resources/views/auth/login.blade.php routes/web.php routes/api.php
git commit -m "feat(auth): add authentication controllers and views"
git add app/Services/AuthService.php app/Services/ActivityLogService.php
git commit -m "feat(services): introduce AuthService and ActivityLogService"

# 4) RBAC
git checkout -b feature/roles-permissions
git add database/migrations/2026_06_05_000001_create_roles_table.php \
        database/migrations/2026_06_05_000002_create_permissions_table.php \
        database/migrations/2026_06_05_000003_create_role_user_table.php \
        database/migrations/2026_06_05_000004_create_permission_role_table.php \
        app/Models/Role.php app/Models/Permission.php app/Http/Middleware/RoleMiddleware.php
git commit -m "feat(rbac): add roles and permissions migrations and middleware"

# 5) Voter & Candidate
git checkout -b feature/voter-management
git add database/migrations/2026_06_05_000005_create_voters_table.php app/Models/Voter.php app/Http/Controllers/Admin/VoterController.php resources/views/admin/voters
git commit -m "feat(voter): add voters model, migration and admin CRUD"

git checkout -b feature/candidate-management
git add database/migrations/2026_06_05_000006_create_candidates_table.php app/Models/Candidate.php app/Http/Controllers/Admin/CandidateController.php resources/views/admin/candidates
git commit -m "feat(candidate): add candidates model, migration and admin CRUD"

# 6) Elections & pivot
git checkout -b feature/election
git add database/migrations/2026_06_05_000007_create_elections_table.php \
        database/migrations/2026_06_05_000008_create_election_candidate_table.php \
        app/Services/ElectionService.php \
        app/Http/Controllers/Admin/ElectionController.php \
        resources/views/admin/elections
git commit -m "feat(election): add elections model, migration and admin CRUD"

# 7) Voting
git checkout -b feature/voting
git add database/migrations/2026_06_05_000009_create_votes_table.php app/Models/Vote.php app/Http/Controllers/Voter/VoteController.php resources/views/voter
git commit -m "feat(vote): add votes migration, model and voter flow"

# 8) Transactions & Blockchain
git checkout -b feature/transactions-blockchain
git add database/migrations/2026_06_05_000010_create_transactions_table.php \
        database/migrations/2026_06_05_000011_create_blockchain_blocks_table.php \
        app/Services/Blockchain app/Http/Controllers/Admin/BlockchainExplorerController.php scripts/init_blockchain.php scripts/debug_blockchain.php scripts/debug_hash.php resources/views/admin/blockchain
git commit -m "feat(blockchain): add blockchain storage, services and explorer"

# 9) Activity logs & dashboard & seeders
git checkout -b feature/activity-logs
git add database/migrations/2026_06_05_000012_create_activity_logs_table.php app/Services/DashboardService.php resources/views/admin/dashboard.blade.php database/seeders/DatabaseSeeder.php
git commit -m "feat(activity): add activity logs and dashboard"

# 10) API endpoints
git checkout -b feature/api
git add app/Http/Controllers/Api app/Http/Controllers/Api/*
git commit -m "feat(api): add API endpoints for elections, candidates and votes"

# 11) UI/UX polish, uploads, receipts, QR
git checkout -b feature/ui-polish
git add resources/views components resources/js public
git commit -m "feat(ui): polish UI, add avatar uploads and receipt generation"

# 12) Final docs & release branch
git checkout -b develop
git merge --no-ff feature/authentication -m "chore: merge feature/authentication into develop"
git merge --no-ff feature/roles-permissions -m "chore: merge feature/roles-permissions into develop"
git merge --no-ff feature/voter-management -m "chore: merge feature/voter-management into develop"
git merge --no-ff feature/candidate-management -m "chore: merge feature/candidate-management into develop"
git merge --no-ff feature/election -m "chore: merge feature/election into develop"
git merge --no-ff feature/voting -m "chore: merge feature/voting into develop"
git merge --no-ff feature/transactions-blockchain -m "chore: merge feature/transactions-blockchain into develop"
git merge --no-ff feature/activity-logs -m "chore: merge feature/activity-logs into develop"
git merge --no-ff feature/api -m "chore: merge feature/api into develop"
git merge --no-ff feature/ui-polish -m "chore: merge feature/ui-polish into develop"

git checkout -b release/v1.0.0
git add README.md CHANGELOG.md DEPLOYMENT.md CONTRIBUTING.md RELEASE_NOTES.md
git commit -m "docs: prepare release v1.0.0"

git checkout main
git merge --no-ff release/v1.0.0 -m "chore(release): release v1.0.0"
git tag -a v1.0.0 -m "v1.0.0"

echo "Finished creating branches and commits locally."
echo "Review log with: git log --oneline --graph --all"
echo "If you want to push to remote, set REMOTE_NAME and REMOTE_URL variables and run:"
echo "  git remote add \"${REMOTE_NAME}\" \"${REMOTE_URL}\""
echo "  git push --all --tags ${REMOTE_NAME}"