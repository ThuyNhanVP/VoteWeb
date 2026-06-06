# Contributing

Cảm ơn bạn đã quan tâm đóng góp cho dự án BlockChain Voting System. Vui lòng làm theo các hướng dẫn dưới đây để đảm bảo quy trình đóng góp đồng nhất và dễ dàng review.

1. Quy trình chung
   - Fork repository.
   - Tạo branch từ develop: `git fetch origin && git checkout -b feature/your-feature origin/develop`
   - Commit từng chức năng nhỏ với message theo Conventional Commits:
     - format: `type(scope): short description`
     - ví dụ: `feat(auth): add login endpoint`
   - Push branch của bạn lên fork và tạo Pull Request vào nhánh `develop`.

2. Kiểm tra trước khi gửi PR
   - Chạy test: `php artisan test`
   - Chạy linter/formatter nếu có (theo cấu hình dự án)
   - Kiểm tra không có lỗi PHP/JS bằng static analysis (nếu dự án cấu hình)

3. Tiêu chí PR
   - Mô tả rõ thay đổi, lý do và cách kiểm thử.
   - Đính kèm screenshots nếu thay đổi UI.
   - Nếu thay đổi DB, cung cấp migration và cập nhật seeder nếu cần.
   - Thêm/ cập nhật tests tương ứng.

4. Coding style
   - Tuân thủ PSR-12 cho PHP.
   - Sử dụng Eloquent/Service Layers; tránh đặt business logic trong Controller.
   - Viết comment rõ ràng cho những đoạn logic phức tạp.

5. Quản lý database migrations
   - Luôn tạo migration mới nếu thay đổi cấu trúc dữ liệu.
   - Không chỉnh sửa migrations đã public (đã merge vào develop/main) nếu môi trường đã dùng chúng trong production — thay vào đó tạo migration đảo ngược.

6. Sử dụng branch
   - Tên branch: `feature/`, `fix/`, `hotfix/`, `chore/`, `docs/`...
   - Rebase lên `develop` trước khi mở PR để giảm xung đột: `git fetch origin && git rebase origin/develop`

7. Code review
   - Trả lời review comment kịp thời.
   - Sửa commit messages có thể bằng interactive rebase trước khi merge.

8. Liên hệ
   - Nếu cần thảo luận lớn hơn, mở Issue mô tả rõ yêu cầu trước khi làm PR.

Cảm ơn bạn — mọi đóng góp đều được trân trọng.