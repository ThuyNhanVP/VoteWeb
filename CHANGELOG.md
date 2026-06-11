# Changelog

Tất cả các thay đổi quan trọng trong dự án sẽ được ghi tại đây.

## [1.0.0] - 2026-06-06
### Added
- Khởi tạo hệ thống (Laravel skeleton).
- Authentication (web session + API qua Sanctum).
- Roles & Permissions (RBAC) với các bảng roles, permissions và pivot.
- Quản lý Voters, Candidates, Elections (CRUD).
- Cơ chế bỏ phiếu: lưu votes với vote_hash, đảm bảo một voter chỉ bỏ 1 lần cho mỗi election.
- Transactions: lưu giao dịch liên quan tới votes, hỗ trợ trạng thái và QR code.
- Blockchain nội bộ: lưu blockchain_blocks, hỗ trợ mining metadata (nonce, difficulty, mining_time).
- Blockchain Explorer (UI admin + API) để xem và xác minh chuỗi.
- Activity logging: ghi lại hành động người dùng (login, create, update, delete, password change).
- Dashboard: thống kê kết quả bầu cử, tổng phiếu, tỷ lệ tham gia.
- API endpoints cho client (public & protected).
- Scripts hỗ trợ khởi tạo và debug blockchain (scripts/init_blockchain.php, debug scripts).
- Seeder mẫu để tạo dữ liệu thử nghiệm.

### Changed
- Tách logic nghiệp vụ vào Service Layer (AuthService, ElectionService, VoteService, BlockchainService, ActivityLogService, DashboardService).

### Fixed
- Fix nhỏ về redirect/auth xử lý (sau QA).

## [Unreleased]
- Tiếp tục tối ưu performance, bổ sung tests mở rộng, UI polish.