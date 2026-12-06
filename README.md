# TechQN – Giai đoạn 1 và 2

PHP 8.1+, MySQL 8 / MariaDB 10.4+, PDO MySQL.

1. Giải nén laptop_shop vào htdocs. Bật Apache và MySQL.
2. Sao lưu database cũ; import Database/techqn.sql vào database techqn trống (script không DROP dữ liệu).
3. Nếu khác root không mật khẩu, sửa Resources/config.php hoặc biến môi trường TECHQN_DB_USER, TECHQN_DB_PASSWORD, TECHQN_DB_HOST, TECHQN_DB_PORT.
4. Mở http://localhost/laptop_shop/. Đây là trang khung, chưa có nghiệp vụ.
5. Kiểm tra cấu trúc: php tests/check.php. Kiểm tra kết nối sau import: php tests/check.php --db.

## Phạm vi
17 bảng; giữ dữ liệu mẫu từ SQL gốc. Employee.accountId nullable; thêm UNIQUE cho liên kết tài khoản và giỏ hàng. Payment một hồ sơ mỗi đơn; Warranty một hồ sơ mỗi dòng hàng. Không thêm isConfirmed. Giữ Account.status kiểu bit theo SQL gốc; chưa quyết định ý nghĩa online/khóa, không tự đổi khi đăng xuất.

CSS, ảnh, icon cũ được giữ nguyên; trang khung mới sử dụng các class CSS cũ, chưa phục dựng tất cả màn hình. Không sao chép PHP nghiệp vụ cũ. 11 Controller và 17 Boundary là khung rỗng có chủ đích; Entity cơ sở có PDO injection. Giai đoạn 3 sẽ xây dựng 17 Entity cụ thể. Không có đăng nhập, giỏ hàng hay quản trị hoạt động ở bản này.

Dữ liệu demo gốc có một số mô tả tiếng Việt bị dấu hỏi; chưa tự sửa nội dung.

Ảnh không tìm thấy theo đường dẫn gốc: không có

## Giai đoạn 3–4 (bản mới nhất)
Phần phạm vi giai đoạn 1–2 ở trên là lịch sử. Đã thêm 17 Entity, đăng ký giao dịch Account + Customer, đăng nhập password_verify, session, CSRF, đăng xuất POST và kiểm tra quyền phía server. Trang dashboard chỉ là màn hình xác nhận vai trò, chưa có nghiệp vụ quản trị. Mỗi request được bảo vệ đọc lại role và department từ CSDL. Account.status được hiểu là tài khoản được phép đăng nhập (1); logout chỉ hủy session, không đặt status=0 vì sẽ khóa tài khoản. Đây là khác biệt có chủ đích với biểu đồ 15; cần thống nhất lại nếu muốn theo dõi online riêng. Customer.getCustomer nhận accountId theo biểu đồ 14; getCustomerById dùng cho hóa đơn theo biểu đồ 31. Các Entity là lớp truy xuất dữ liệu, nghiệp vụ kiểm tra tồn kho, trạng thái, quyền sở hữu sẽ được thực hiện trong Controller ở giai đoạn sau. Không thêm bảng.

Tài khoản demo: admin@techqn.test, sales@techqn.test, catalog@techqn.test, accounting@techqn.test, customer@techqn.test. Mật khẩu chung TechQN@2026, chỉ dùng localhost. Nếu đã import SQL giai đoạn 1–2 thì không cần import lại. Thử đăng nhập, đăng xuất, đăng ký email mới; truy cập index.php?page=admin bằng tài khoản khách phải nhận 403. Kiểm tra: php tests/phase34.php; php tests/phase34.php --db sau khi import. Môi trường tạo ZIP thiếu PDO MySQL nên chưa kiểm thử SQL thực tế hay luồng đăng nhập end-to-end.

## Giai đoạn 5–6
Trang products, detail, cart, checkout đã triển khai. Giỏ hàng yêu cầu tài khoản khách hàng. Checkout COD toàn bộ giỏ, phí giao hàng demo 30.000đ; không tích hợp vận chuyển thực. Transaction khóa tài khoản và sản phẩm, kiểm tra tồn kho, tạo Order/OrderItem/ShippingInfo/Payment và xóa giỏ. Không đổi schema. Lịch sử, hủy đơn, đánh giá và quản trị ở các giai đoạn sau. Chưa chạy MySQL do môi trường thiếu PDO MySQL; đã kiểm tra cú pháp PHP.

## Giai đoạn 7–8
Trang profile, orders, sales-orders, warranty; đánh giá trên detail. COD giao thành công ghi thanh toán và bảo hành 12 tháng; hủy đơn hoàn tồn kho. Email đăng nhập và ngày sinh hiện chỉ đọc trong hồ sơ. Chưa chạy MySQL/browser; trạng thái giao hàng là demo nội bộ, không kết nối hãng vận chuyển. Các vai trò catalog/accounting/admin chưa hoàn thiện.

## Giai đoạn 9–10
- Catalog: dashboard → Danh mục / Quản lý sản phẩm; ảnh JPG/PNG/WEBP tối đa 5 MB. Danh mục còn sản phẩm và sản phẩm có giao dịch không được xóa.
- Accounting: dashboard → Đơn hàng và hóa đơn; tra cứu mã đơn, xem khách hàng, chi tiết, thanh toán. COD chỉ ghi nhận đã thanh toán khi đã giao; có thể bổ sung bản ghi Payment thiếu. Không thay đổi SQL.
- Loại thông số được chọn trong form; chưa ràng buộc loại theo danh mục tùy tạo. Chưa có kiểm thử MySQL/trình duyệt; kiểm tra cú pháp PHP và ZIP. Báo cáo doanh thu ở giai đoạn 12.

## Giai đoạn 11–12
Admin: `?page=employees`, `?page=activity`; kế toán: `?page=revenue`. Cấp tài khoản sau khi tạo hồ sơ, bộ phận xác định quyền. Không xóa nhân viên có đơn hàng liên quan. Doanh thu theo Payment đã thanh toán; báo cáo hoạt động theo ngày tạo đơn, danh mục và trạng thái, giá trị hàng hóa không gồm phí giao hàng. Không đổi SQL. Kiểm tra cú pháp và tổng hợp báo cáo bằng PHP CLI; chưa chạy MySQL/trình duyệt do thiếu PDO MySQL. Khoảng ngày tùy chọn thay cho bộ chọn tháng/năm riêng.

## Giai đoạn 13 — Bản bàn giao
Header/footer chung, SVG cục bộ, màu hồng/đen theo CSS cũ, trang chủ danh mục có liên kết thật, dashboard theo quyền, CSS responsive bổ sung final.css. Bỏ Boundary NhanVienBanHangUI rỗng. Giữ SQL và nghiệp vụ 1–12. Chạy `php tests/check.php`, `php tests/phase34.php`, `php tests/phase1112.php`, `php tests/final.php`. Kiểm tra PHP CLI không thay thế kiểm thử MySQL: môi trường thiếu PDO MySQL, Chromium headless không hoàn thành chụp màn hình. Chưa xác nhận toàn bộ UI trực quan, đối chiếu từng chữ ký UML hay nghiệp vụ end-to-end. Trang chủ hiện hiển thị danh mục, không có danh sách sản phẩm nổi bật như bản cũ; xem danh sách tại Sản phẩm. Không tích hợp hãng vận chuyển. Cần kiểm tra trên XAMPP trước khi nộp.

## Cài đặt SQL duy nhất
Chỉ sử dụng Database/techqn.sql. Sao lưu trước; import vào database techqn trống. Không DROP database.
