# KẾ HOẠCH & BÁO CÁO KIỂM THỬ TOÀN DIỆN DỰ ÁN LAPTOPSHOP (`DA-LapTopShop_NTH`)

- **Dự án:** Hệ thống Thương mại Điện tử & Quản lý Bán lẻ Laptop — **LaptopShop** (`DA-LapTopShop_NTH` — Nguyễn Trung Hiếu)
- **Nền tảng kỹ thuật:** PHP 8.5.12 • Laravel Framework 12.0 • MySQL/MariaDB (InnoDB) • Bootstrap 5.3.8 CDN • FontAwesome 6.5.2 • Chart.js • `anayarojo/shoppingcart` 4.2 • `maatwebsite/excel` 4.0 • `laravel/socialite` 5.33
- **Môi trường kiểm thử:** Windows / XAMPP (`Apache httpd` + `MySQL 127.0.0.1:3306` • DB: `laptopshop` • URL: `http://localhost/laptopshop`)
- **Commit kiểm thử:** `7cb9127da4c2041f384017c98c057909396849be`
- **Ngày thực hiện:** `30/11/2026`
- **Quy trình áp dụng:** `/full-test` (4 Pha: Build & Backend Test → Playwright Regression → Browser Subagent E2E/UI Audit → Báo cáo tổng hợp & Đề xuất khắc phục, **giữ nguyên 100% mã nguồn và CSDL gốc**)

---

## MỤC LỤC

1. [Tổng quan Kết quả Quy trình `/full-test` (4 Pha)](#1-tổng-quan-kết-quả-quy-trình-full-test-4-pha)
2. [Giải đáp chuyên sâu: Dự án có "JSON ảo" hay dữ liệu giả lập không?](#2-giải-đáp-chuyên-sâu-dự-án-có-json-ảo-hay-dữ-liệu-giả-lập-không)
3. [Kế hoạch Kiểm thử Tổng thể (Master Test Plan)](#3-kế-hoạch-kiểm-thử-tổng-thể-master-test-plan)
4. [Danh mục Đầy đủ Module, Feature & Function Toàn Dự Án (20 Phân hệ)](#4-danh-mục-đầy-đủ-module-feature--function-toàn-dự-án-20-phân-hệ)
5. [Kết quả Thực thi Chi tiết Pha 1: Build, Lint, PHPUnit & 21 Bộ Functional Test + 72 Views](#5-kết-quả-thực-thi-chi-tiết-pha-1-build-lint-phpunit--21-bộ-functional-test--72-views)
6. [Kết quả Thực thi Chi tiết Pha 2: Regression Test (Playwright)](#6-kết-quả-thực-thi-chi-tiết-pha-2-regression-test-playwright)
7. [Kết quả Thực thi Chi tiết Pha 3: Kiểm thử Giao diện & Luồng thực tế (Browser Subagent)](#7-kết-quả-thực-thi-chi-tiết-pha-3-kiểm-thử-giao-diện--luồng-thực-tế-browser-subagent)
8. [Danh sách Toàn bộ Lỗi Phát hiện & Đề xuất Khắc phục Chi tiết](#8-danh-sách-toàn-bộ-lỗi-phát-hiện--đề-xuất-khắc-phục-chi-tiết)

---

## 1. TỔNG QUAN KẾT QUẢ QUY TRÌNH `/full-test` (4 PHA)

| Pha | Hạng mục kiểm thử | Trạng thái | Tóm tắt số liệu thực tế |
| :--- | :--- | :---: | :--- |
| **Pha 1A** | **Frontend Build (`npm run build`)** | **WARN (N/A)** | Môi trường máy chưa cài Node.js/`npm`; tuy nhiên giao diện dùng trực tiếp CDN Bootstrap 5.3.8 & FontAwesome 6.5.2 (không gọi `@vite`), nên không ảnh hưởng chạy thực tế. |
| **Pha 1B** | **PHP Syntax Lint (`php -l`)** | **PASS** | Kiểm tra **171/171** file `.php` toàn dự án: **0 lỗi cú pháp**. (Có 2 cảnh báo Deprecated trên PHP 8.5 tại `config/database.php`). |
| **Pha 1C** | **Unit & Feature Test (`phpunit`)** | **FAIL (1/2)** | `Unit\ExampleTest`: **PASS**. `Feature\ExampleTest` (`GET /`): **FAIL (404)** do `.env` đặt `APP_URL=http://localhost/laptopshop` nhưng `phpunit.xml` chưa ghi đè `APP_URL=http://localhost`. |
| **Pha 1D** | **Render Smoke Test (Toàn bộ GET Views)** | **PASS (72/72)** | Thực thi render thực tế **72/72** màn hình GET (17 Frontend + 6 Customer + 49 Admin): đạt **100% HTTP 200 OK**, 0 lỗi Blade/SQL. |
| **Pha 1E** | **Functional & Integration Suite (11 Nhóm Module)** | **FAIL (3 Fail, 5 Warn, 13 Pass)** | Chạy 21 kịch bản tích hợp sâu có `DB::rollBack()` (`db_clean_verified = true`): phát hiện **3 lỗi nghiêm trọng** (2 lỗi HTTP 500, 1 lỗi khóa hóa đơn + lỗ hổng bảo hành SĐT) và **5 cảnh báo nghiệp vụ**. |
| **Pha 2** | **Regression Test (`npx playwright test`)** | **WARN (Chưa cài)** | Dự án chưa cài đặt `@playwright/test` và chưa có thư mục test E2E Playwright; máy local chưa cài `npx`. |
| **Pha 3** | **Soi UI, Luồng thực tế, Console & Network (Browser)** | **PASS (kèm lưu ý UI)** | Mở trực tiếp `http://localhost/laptopshop` (16 URL Desktop + Mobile): **0 lỗi JS Console**, **0 lỗi Network 4xx/5xx**, 100% ảnh hiển thị tốt, giỏ hàng & mã `SINHVIEN500K` chạy chuẩn; phát hiện **2 lỗi UI** (tràn badge giá trên Mobile `375px` và mũi tên kép ở `<select>`) cùng **4 lỗi bản địa hóa/UX nhỏ**. |
| **Pha 4** | **Tổng hợp Báo cáo & Kiểm toán JSON ảo** | **PASS** | Xuất báo cáo đầy đủ tại `test_DA-LapTopShop_NTH.md`; chưa tự ý sửa bất kỳ file code nào theo đúng quy tắc `/full-test`. |

---

## 2. GIẢI ĐÁP CHUYÊN SÂU: DỰ ÁN CÓ "JSON ẢO" HAY DỮ LIỆU GIẢ LẬP KHÔNG?

### 2.1. Kết luận về mặt kỹ thuật (File `.json` ảo / Mock API / Mảng JSON cứng)
> **KẾT LUẬN: KHÔNG CÓ "JSON ẢO" TRONG DỰ ÁN.**

Qua rà soát toàn bộ mã nguồn (`app/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`, `tests/`) và cấu trúc 22 bảng trong MySQL `laptopshop`:

1. **Không có file `.json` chứa dữ liệu giả lập:** Toàn dự án chỉ có 2 file cấu hình chuẩn là `composer.json` và `package.json` (thậm chí không có `lang/vi.json`).
2. **Không có API trả JSON giả hoặc gọi Mock API ngoài:** Toàn bộ ứng dụng hoạt động theo kiến trúc **Server-Side Rendered MPA (Blade + Eloquent ORM)** thuần túy:
   - `0` lần gọi `response()->json()`, `json_decode()`, `@json(...)`, `fetch()`, `$.ajax()`, `$.getJSON()`.
   - `resources/js/bootstrap.js:9-12` có khai báo `axios` mặc định của Laravel khung sườn nhưng không được nhúng (`@vite` không dùng) và không gọi ở bất kỳ đâu.
   - Trong CSDL MySQL `laptopshop` không có cột nào kiểu `json` (toàn bộ 22 bảng đều là bảng quan hệ chuẩn 3NF với dữ liệu thực tế: 7 người dùng, 5 loại SP, 8 hãng, 13 laptop, 13 ảnh phụ, 3 nhà cung cấp, 2 phiếu nhập, 6 tình trạng, 3 mã giảm giá, 3 đơn hàng, 4 hóa đơn, 1 phiếu bảo hành, 4 chủ đề, 3 bài viết, 3 bình luận, 3 đánh giá, 3 banner, 2 liên hệ).
3. **Vị trí duy nhất dùng `json_encode` / `JSON.parse` là dữ liệu THẬT 100% từ MySQL:**
   - Tại `resources/views/admin/home.blade.php:70` & `:162`:
     ```html
     <canvas id="revenueChart" height="110" data-revenue="{{ json_encode($doanhThuTheoThang) }}"></canvas>
     ```
   - Biến `$doanhThuTheoThang` được tính trực tiếp bằng truy vấn `SUM(tongthanhtoan)` theo từng tháng của bảng `hoadon` (`trangthai = 'da_thanh_toan'`) tại `app/Http/Controllers/QuanTriVienController.php:24-33` — hoàn toàn **không phải số liệu biểu đồ ảo**.

---

### 2.2. Phát hiện 6 hạng mục "Nghiệp vụ giả lập / Dữ liệu gán cứng (Hardcoded / Simulated Flows)"
Mặc dù **không dùng JSON ảo**, dự án hiện có **6 điểm giả lập nghiệp vụ hoặc gán cứng dữ liệu tĩnh** mà nhóm phát triển / hội đồng chấm đồ án cần nắm rõ:

| STT | Hạng mục giả lập / Hardcoded | Vị trí file & dòng lệnh | Bản chất hoạt động hiện tại |
| :-: | :--- | :--- | :--- |
| 1 | **Giả lập cổng thanh toán Online (`VNPAY`, `MOMO`, `CHUYENKHOAN` VietQR)** | `resources/views/user/dathang.blade.php:63-85`<br>`app/Http/Controllers/KhachHangController.php:100,163-164,216` | Giao diện cho chọn `VNPAY`, `MOMO`, `CHUYENKHOAN` (hiển thị STK mẫu cứng `0123456789 — CONG TY LAPTOPSHOP`), nhưng Backend **chưa tích hợp API thanh toán**, không sinh mã QR động, không có route callback/IPN. Khi bấm đặt hàng, hệ thống chỉ lưu chuỗi tên phương thức vào `donhang.phuongthuc_thanhtoan` với `trangthai_thanhtoan = false` rồi chuyển thẳng tới trang *"Đặt hàng thành công!"*. |
| 2 | **Gợi ý cứng mã giảm giá mẫu trên giao diện Giỏ hàng** | `resources/views/frontend/giohang.blade.php:136,142` | Dòng gợi ý `SINHVIEN500K, GAMING5, NEWUSER300K` được viết cứng trong HTML thay vì truy vấn các mã đang còn hiệu lực từ bảng `magiamgia`. |
| 3 | **Giá nhập kho mặc định & công thức gợi ý giả định 80% giá bán** | `resources/views/admin/phieunhap/them.blade.php:94,104,147-149` | Dòng nhập kho mặc định gán cứng `value="10000000"` (`10.000.000đ`) và JS tự điền giá nhập gợi ý bằng `80% * dongia` bán lẻ thay vì lấy lịch sử giá nhập gần nhất của nhà cung cấp. |
| 4 | **Tự sinh số Serial Number giả định khi xuất HĐ / Bảo hành** | `app/Http/Controllers/HoaDonController.php:178-180`<br>`app/Http/Controllers/BaoHanhController.php:157-159` | Nếu nhân viên bỏ trống ô Serial khi xuất hóa đơn, hệ thống tự sinh mã dạng `SN-{SKU}-{HD_ID}-{STT}` thay vì bắt buộc quét/nhập Serial thật của nhà sản xuất. |
| 5 | **Text khuyến mãi cứng & vị trí Banner chưa nối ra Frontend** | `resources/views/frontend/home.blade.php:25-27`<br>`app/Http/Controllers/HomeController.php:46-50`<br>`app/Http/Controllers/BannerController.php:29,62` | Khi banner thiếu file ảnh vật lý, trang chủ hiện text cứng *"Ưu đãi sinh viên giảm ngay đến 500.000đ..."*. Ngoài ra `HomeController` có truy vấn `$bannerPhu` (`vitri = 'banner_phu'`) và `BannerController` cho tạo banner `vitri = 'popup'`, nhưng cả 2 vị trí này **chưa được render** trên bất kỳ file Blade Frontend nào. |
| 6 | **Thiếu bộ Migration & Seeder thực tế trong mã nguồn Git** | `database/migrations/` (chỉ có 3 file gốc)<br>`database/seeders/DatabaseSeeder.php:18-21` | `DatabaseSeeder` chỉ chứa user mẫu `test@example.com` của Laravel. Toàn bộ 20 bảng nghiệp vụ (`sanpham`, `donhang`, `hoadon`, `phieubaohanh`...) và các cột mở rộng của bảng `users` đang tồn tại trong MySQL nhưng **chưa có file Migration** trong dự án. |

---

## 3. KẾ HOẠCH KIỂM THỬ TỔNG THỂ (MASTER TEST PLAN)

### 3.1. Mục tiêu Kiểm thử
1. Đảm bảo độ phủ **100% các phân hệ (20 Modules), Controllers (25), Models (21), Middlewares (2), Import/Export (4), Mail (1) và Giao diện (76 Blade Views / ~92 Routes)**.
2. Kiểm chứng tính đúng đắn của các luồng nghiệp vụ cốt lõi: **Tìm kiếm/Lọc → Giỏ hàng & Voucher → Đặt hàng → Duyệt đơn & Xuất hóa đơn VAT (trừ tồn kho, gắn Serial) → Hủy đơn/Hóa đơn (hoàn kho, hoàn voucher) → Nhập kho → Bảo hành điện tử 2 chiều → Phân quyền RBAC (`admin`, `staff`, `user`, `guest`)**.
3. Đảm bảo **An toàn dữ liệu tuyệt đối (Non-Destructive Testing)**: Mọi kịch bản test ghi/sửa/xóa DB đều bọc trong `InnoDB Transaction` và `DB::rollBack()`, kết hợp đối chiếu snapshot số bản ghi trước – sau (`db_clean_verified = true`).

### 3.2. Phương pháp & Cấp độ Kiểm thử
- **Static & Architectural Audit:** Phân tích mã nguồn tĩnh, kiểm tra lỗ hổng bảo mật (XSS, CSRF qua GET, IDOR, Brute-force, PII Leak, SSL Verify), ràng buộc khóa ngoại và tính nhất quán Model – Migration – Controller – View.
- **Syntax & Unit/Feature Level:** Chạy `php -l` toàn bộ 171 file PHP và `vendor/bin/phpunit`.
- **Integration & Functional Level:** Kịch bản tự động gửi HTTP Request trực tiếp qua `Illuminate\Contracts\Http\Kernel` cho 21 nhóm luồng nghiệp vụ và 72 màn hình GET.
- **System / UI / Browser E2E Level:** Dùng Browser Subagent kiểm tra trực tiếp trên `http://localhost/laptopshop` ở cả khung nhìn **Desktop (`1440×900`)** và **Mobile (`375×812`)**, theo dõi DOM overflow, trạng thái tải ảnh, JS Console và Network Tab.

---

## 4. DANH MỤC ĐẦY ĐỦ MODULE, FEATURE & FUNCTION TOÀN DỰ ÁN (20 PHÂN HỆ)

| Mã | Phân hệ (Module) | Controller / Class chính | Các Function / Tính năng chi tiết được kiểm thử | Số Route | Đánh giá |
| :-: | :--- | :--- | :--- | :-: | :---: |
| **M01** | **Trang chủ & Điều hướng** | `HomeController`, `AppServiceProvider` | `index()`, `getHome()`, View Composer nạp danh mục/hãng/chủ đề vào Navbar & Footer, Hero Slider, Laptop nổi bật, Laptop theo phân khúc, Tin mới | 2 | **PASS** |
| **M02** | **Danh mục, Tìm kiếm & Chi tiết Laptop** | `HomeController` | `getSanPham()`, `getSanPhamTheoHang()`, `getTimKiem()`, `renderDanhSachSanPham()` (lọc loại, hãng, 4 mức giá, 4 kiểu sắp xếp, phân trang 9 SP), `getSanPham_ChiTiet()` (gallery ảnh phụ, 10 thông số, sao trung bình, SP liên quan) | 5 | **PASS (1 Warn)** |
| **M03** | **Giỏ hàng & Mã giảm giá (Frontend)** | `HomeController` (`Cart`) | `getGioHang()`, `getGioHang_Them()` (`muangay`), `getGioHang_Tang()`, `getGioHang_Giam()`, `postGioHang_CapNhat()`, `getGioHang_Xoa()`, `postApDungMaGiamGia()` (kiểm tra hạn, lượt dùng, đơn tối thiểu, gỡ mã) | 7 | **WARN** |
| **M04** | **Tin tức, Giới thiệu & Liên hệ** | `HomeController` | `getBaiViet()`, `getBaiViet_ChiTiet()` (hỗ trợ cả slug & `-{id}.html`, chống tăng ảo `luotxem` theo session), `getGioiThieu()`, `getLienHe()`, `postLienHe()` | 6 | **PASS** |
| **M05** | **Xác thực Khách hàng & Google OAuth** | `Auth\*Controller`, `HomeController`, `SeparateAdminSession` | Đăng nhập/Đăng xuất (`web` guard), Đăng ký, Quên/Đặt lại mật khẩu (`CustomResetPasswordNotification`), `getGoogleLogin()`, `getGoogleCallback()`, tách riêng cookie `laptopshop_client_session` | 11 | **WARN** |
| **M06** | **Thanh toán & Quản lý Đơn hàng Khách** | `KhachHangController`, `DatHangThanhCongEmail` | `getHome()`, `getDatHang()`, `postDatHang()` (`lockForUpdate`, trừ voucher, sinh mã `DH...`, gửi mail xác nhận), `getDatHangThanhCong()`, `getDonHang()`, `getDonHang_ChiTiet()` (chống IDOR), `postHuyDonHang()` (hoàn voucher) | 8 | **WARN** |
| **M07** | **Hồ sơ, Đánh giá & Bình luận Khách** | `KhachHangController` | `getHoSo()`, `postHoSo()`, `postDoiMatKhau()`, `postDanhGia()` (1–5 sao), `postBinhLuan()` (chờ Admin duyệt) | 5 | **PASS** |
| **M08** | **Tra cứu & Yêu cầu Bảo hành Khách** | `BaoHanhController` | `getTraCuu()` (công khai theo S/N, SĐT, mã phiếu, số HĐ), `getKhachHangBaoHanh()` (đồng bộ 2 chiều thiết bị & phiếu), `postKhachHangYeuCau()` (chặn gửi trùng phiếu đang xử lý) | 3 | **FAIL (Bảo mật)** |
| **M09** | **Xác thực Quản trị, RBAC & Dashboard** | `AdminLoginController`, `RoleMiddleware`, `QuanTriVienController` | Đăng nhập/Đăng xuất `/admin/login` (`laptopshop_admin_session`), phân quyền `role:admin,staff` và `role:admin`, thống kê KPI, biểu đồ doanh thu 12 tháng Chart.js, cảnh báo tồn kho `<= 10` | 5 | **PASS (Thiếu Throttle)** |
| **M10** | **Quản trị Loại sản phẩm** | `LoaiSanPhamController` | `getDanhSach()`, `getThem()`, `postThem()`, `getSua()`, `postSua()`, `getXoa()` (chặn xóa khi đang có SP) | 6 | **PASS** |
| **M11** | **Quản trị Hãng sản xuất & Excel** | `HangSanXuatController`, `HangSanXuatExport/Import` | CRUD hãng + upload/xóa logo `brands/`, chặn xóa khi có SP, `postNhap()` (Import Excel), `getXuat()` (Export `.xlsx`) | 8 | **PASS** |
| **M12** | **Quản trị Sản phẩm, Album ảnh & Excel** | `SanPhamController`, `SanPhamExport/Import` | Danh sách + lọc từ khóa/loại/hãng, Thêm/Sửa 23 trường + upload ảnh chính & nhiều ảnh phụ (`SanPhamHinhAnh`), `getXoaAnhPhu()`, `getXoa()` (chặn xóa nếu đã phát sinh đơn/nhập/HĐ), Nhập/Xuất Excel | 9 | **PASS (Thiếu cột mô tả Excel)** |
| **M13** | **Quản trị Tình trạng & Mã giảm giá** | `TinhTrangController`, `MaGiamGiaController` | CRUD tình trạng đơn hàng; CRUD mã giảm giá (`percent`/`fixed`), bật/tắt `getKichHoat()`, chặn xóa mã đã gắn đơn hàng | 13 | **WARN** |
| **M14** | **Quản trị Đơn hàng** | `DonHangController` | Lọc theo mã đơn/tên/SĐT/tình trạng, cập nhật thông tin giao hàng & trạng thái thanh toán/đơn hàng, chặn hủy/xóa đơn đã có hóa đơn hiệu lực | 4 | **WARN** |
| **M15** | **Quản trị Hóa đơn VAT & Serial** | `HoaDonController` | `getDanhSach()`, `getLapHoaDon()` (tách từng máy nhập S/N), `postLapHoaDon()` (trừ kho `lockForUpdate`, tính thuế VAT, tự sinh S/N & hạn bảo hành, chuyển đơn `1→2`), `getChiTiet()`, `getInHoaDon()`, `postHuy()` (hoàn kho) | 6 | **FAIL (Bug khóa đơn)** |
| **M16** | **Quản trị Bảo hành Kỹ thuật** | `BaoHanhController` | Lọc tiến độ ưu tiên 6 trạng thái, lập phiếu tiếp nhận (tự khớp HĐ/Serial/User), cập nhật kết quả sửa chữa & chi phí phát sinh, in phiếu A4 (`getInPhieu`), xóa phiếu | 7 | **PASS** |
| **M17** | **Quản trị Kho: Nhà cung cấp & Phiếu nhập** | `NhaCungCapController`, `PhieuNhapController` | CRUD nhà cung cấp; lập phiếu nhập nhiều dòng động (`postThem` cộng tồn kho), xem chi tiết, xóa phiếu nhập (`getXoa` kiểm tra tồn kho thực tế trước khi trừ ngược) | 11 | **FAIL (Lỗi 500 mảng lệch)** |
| **M18** | **Quản trị Nội dung (Chủ đề, Bài viết, Bình luận, Đánh giá)** | `ChuDeController`, `BaiVietController`, `BinhLuanBaiVietController`, `DanhGiaController` | CRUD chủ đề & bài viết (kèm ảnh bìa), bật/tắt kiểm duyệt & hiển thị bài viết/bình luận, duyệt/xóa đánh giá sao sản phẩm | 23 | **PASS (Lưu ý XSS)** |
| **M19** | **Quản trị Banner & Liên hệ CSKH** | `BannerController`, `LienHeController` | CRUD Banner/Slider + bật/tắt hiển thị; lọc & ghi chú xử lý yêu cầu liên hệ tư vấn | 11 | **WARN** |
| **M20** | **Quản trị Tài khoản Hệ thống** | `UserController` | Chỉ cho phép `role:admin`: danh sách phân nhóm quyền, thêm/sửa/đổi mật khẩu/phân quyền (`admin`, `staff`, `user`), chặn tự xóa chính mình & tài khoản đã có giao dịch | 6 | **FAIL (Lỗi 500 trùng username)** |

---

## 5. KẾT QUẢ THỰC THI CHI TIẾT PHA 1: BUILD, LINT, PHPUNIT & 21 BỘ FUNCTIONAL TEST + 72 VIEWS

### 5.1. Lệnh Build & Kiểm tra Cú pháp PHP (`php -l`)
```text
=== 1. NPM BUILD CHECK ===
'npm' is not recognized as an internal or external command, operable program or batch file.
(Ghi chú: layouts/frontend.blade.php và layouts/app.blade.php nạp trực tiếp Bootstrap 5.3.8 & FontAwesome 6.5.2 qua CDN, không sử dụng Vite bundle nên ứng dụng vận hành bình thường không cần build asset).

=== 2. PHP SYNTAX LINT (ALL WORKTREE PHP FILES) ===
Checked 171 PHP files. Syntax errors: 0
```

### 5.2. Kết quả chạy PHPUnit gốc (`vendor\bin\phpunit`)
```text
PHPUnit 11.5.58 by Sebastian Bergmann and contributors.
Runtime:       PHP 8.5.12
Configuration: C:\xampp\htdocs\laptopshop\phpunit.xml

.F                                                                  2 / 2 (100%)

1) Tests\Feature\ExampleTest::test_the_application_returns_a_successful_response
Expected response status code [200] but received 404.
Failed asserting that 404 is identical to 200.
C:\xampp\htdocs\laptopshop\tests\Feature\ExampleTest.php:17

FAILURES!
Tests: 2, Assertions: 2, Failures: 1, Deprecations: 2.
```
- **Nguyên nhân chính xác:** File `.env` cấu hình `APP_URL=http://localhost/laptopshop` (chạy trong thư mục con của XAMPP), trong khi `phpunit.xml` chưa cấu hình `<env name="APP_URL" value="http://localhost"/>`. Khi PHPUnit gọi `$this->get('/')`, Laravel ghép URL thành `http://localhost/laptopshop/` khiến router tìm route `/laptopshop` (không tồn tại) và trả về `404`.
- **2 cảnh báo Deprecation trên PHP 8.5:** Hằng số `PDO::MYSQL_ATTR_SSL_CA` tại `config/database.php:61` và `config/database.php:81` đã bị deprecated từ PHP 8.5 (khuyến nghị đổi sang `Pdo\Mysql::ATTR_SSL_CA`).

### 5.3. Kết quả Smoke Test Render toàn bộ 72 màn hình GET
Đã thực thi kiểm thử nạp giao diện cho toàn bộ **72 màn hình GET** (17 trang công khai, 6 trang khu vực Khách hàng, 49 trang Quản trị gồm toàn bộ màn hình danh sách, thêm, sửa, chi tiết, lập hóa đơn, bản in A4):
```json
{
    "tested_views": 72,
    "passed_200": 72,
    "failures": []
}
```

### 5.4. Kết quả 21 Kịch bản Kiểm thử Tích hợp & Nghiệp vụ (`db_clean_verified: true`)

| Mã TC | Phân hệ | Kịch bản kiểm thử thực tế | HTTP | Kết quả | Ghi chú / Phát hiện thực tế |
| :--- | :--- | :--- | :---: | :---: | :--- |
| `TC-FE-01` | Frontend | Trang chủ `GET /` nạp slider, hãng, SP nổi bật, danh mục, tin mới | `200` | **PASS** | Hiển thị đầy đủ dữ liệu từ MySQL. |
| `TC-FE-02` | Frontend | Danh sách SP, lọc theo loại, hãng, tìm kiếm từ khóa + mức giá + sắp xếp, slug sai | `200/404` | **PASS** | Đúng kết quả lọc/sắp xếp; slug danh mục không tồn tại trả `404` chuẩn. |
| `TC-FE-03` | Frontend | Chi tiết SP & kiểm tra tính hợp lệ của `$tenloai_slug` trên URL | `200/200` | **WARN** | Trang chi tiết SP bỏ qua kiểm tra `$tenloai_slug` (`/san-pham/danh-muc-bia-dat/{slug}` vẫn trả `200`). |
| `TC-FE-04` | Frontend | Danh sách tin, lọc chủ đề, chi tiết bài viết (`.html` & slug) + bộ đếm lượt xem | `200` | **PASS** | Lượt xem tăng đúng `+1` duy nhất trong cùng phiên (`147 → 148`). |
| `TC-FE-05` | Frontend | Trang Giới thiệu & gửi form Liên hệ (dữ liệu sai + dữ liệu hợp lệ) | `200/302` | **PASS** | Validate chặt và lưu bản ghi `LienHe` mới vào DB thành công. |
| `TC-FE-06` | Bảo hành (Public) | Tra cứu bảo hành công khai với từ khóa ngắn (`tukhoa=0`) | `200` | **WARN** | Truy vấn dùng `LIKE '%0%'` làm lộ hàng loạt Serial, số HĐ và thông tin thiết bị của nhiều khách hàng (rò rỉ PII). |
| `TC-CART-01` | Giỏ hàng | Giỏ hàng rỗng, thêm SP, tăng/giảm/cập nhật/xóa & click thêm lặp lại vượt tồn kho | `200` | **WARN** | Tăng/giảm/cập nhật/xóa chuẩn; **nhưng** `getGioHang_Them` không kiểm tra tổng `qty` đã nằm trong giỏ nên cho cộng dồn `qty = 3` vượt tồn kho (`soluong = 2`). |
| `TC-CART-02` | Mã giảm giá | Áp mã hợp lệ, kiểm tra mã hết hạn giữa phiên ở `getGioHang` / `getDatHang` | `302/200` | **WARN** | Áp mã giảm `500.000đ` đúng; nhưng nếu mã hết hạn sau khi đã lưu vào session, trang Giỏ hàng & Thanh toán vẫn hiển thị được giảm giá rồi lúc bấm Đặt hàng mới âm thầm thu nguyên giá. |
| `TC-AUTH-01` | Auth Khách | Chặn khách vãng lai vào `/khach-hang` & Đăng ký tài khoản mới | `302/302` | **PASS** | Chuyển hướng `/login` chuẩn; tạo user mới với `role = 'user'` (`username = NULL`). |
| `TC-ORDER-01` | Đặt hàng | Đặt hàng chọn `VNPAY` có áp dụng Voucher, kiểm tra cổng thanh toán & giữ kho | `200→302` | **WARN** | Tạo đơn & trừ lượt voucher (`3 → 2`) đúng; tuy nhiên `VNPAY` chỉ giả lập (chuyển thẳng về trang thành công) và chưa giữ chỗ tồn kho trước khi xuất HĐ. |
| `TC-ORDER-02` | Đơn hàng Khách | Xem chi tiết đơn chính chủ, chống IDOR xem đơn người khác & khách hủy đơn | `200/404/302` | **PASS** | Chống IDOR trả `404` an toàn; hủy đơn chuyển `tinhtrang_id = 6` và hoàn lại lượt voucher (`1 → 2`). |
| `TC-USER-01` | Tài khoản Khách | Cập nhật hồ sơ, đổi mật khẩu (sai/đúng MK cũ), gửi đánh giá SP & bình luận bài viết | `302/302` | **PASS** | Đổi bcrypt password thành công; đánh giá SP hiển thị ngay (`kiemduyet=1`), bình luận bài viết chờ duyệt (`kiemduyet=0`). |
| `TC-WARR-01` | Bảo mật Bảo hành | Khách bất kỳ đổi SĐT hồ sơ trùng SĐT hóa đơn người khác rồi mở `/khach-hang/bao-hanh` | `200` | **FAIL** | **LỖ HỔNG BẢO MẬT:** Chỉ cần sửa SĐT hồ sơ thành `0987654321`, tài khoản khác nhìn thấy ngay thiết bị `R5NRCX04829121B` và có thể gửi yêu cầu bảo hành thay chủ máy! |
| `TC-WARR-02` | Bảo hành Admin | Admin lập phiếu bảo hành khách vãng lai (không gắn HĐ) và cập nhật kết quả xử lý | `302→302` | **PASS** | Tạo và cập nhật tiến độ phiếu bảo hành vãng lai hoạt động ổn định. |
| `TC-RBAC-01` | Admin Auth & RBAC | Guest `→ 302`, User thường đăng nhập Admin bị chặn, Staff vào `/admin/nguoidung` `→ 403`, Admin `→ 200` | `302/200/403/200` | **PASS** | Phân quyền `auth:admin` & `role` hoạt động chính xác. |
| `TC-CAT-01` | Danh mục & Excel | CRUD Loại SP, Hãng, Sản phẩm + chặn xóa khi có ràng buộc + Xuất Excel `.xlsx` | `302/200/200` | **PASS** | Ràng buộc khóa ngoại bảo vệ dữ liệu tốt; tải file Excel thành công (lưu ý `SanPhamExport/Import` thiếu cột `motasanpham`). |
| `TC-VOUCHER-ADM-01` | Mã giảm giá Admin | Tạo mã giảm giá bỏ trống `ngaybatdau` nhưng có `ngayketthuc` | `302` | **PASS** | Tạo mã thành công. |
| `TC-INVOICE-01` | Hóa đơn & Tồn kho | Xuất HĐ (`-2` kho) → Hủy HĐ (`+2` hoàn kho) → Thử xuất lại HĐ mới cho đơn hàng | `302/302/302` | **FAIL** | **(1) BUG NGHIÊM TRỌNG (`DonHang.php:56`):** Sau khi hủy HĐ (`da_huy`), quan hệ `$donhang->HoaDon` vẫn trả về HĐ đã hủy khiến đơn hàng bị **khóa vĩnh viễn** (không thể xuất lại HĐ mới, không thể xóa đơn)! **(2) Lệch giá VAT:** Đơn hàng khách chốt `20.000.000đ` nhưng khi xuất HĐ cộng thêm 10% VAT thành `22.000.000đ`. |
| `TC-STOCK-01` | Kho hàng | Lập phiếu nhập (`+4` kho) → Xóa phiếu nhập (`-4` kho) + Gửi mảng dòng nhập lệch độ dài | `302/302/500` | **FAIL** | Cộng/trừ tồn kho chuẩn xác; **nhưng** khi mảng `sanpham_id[]` và `soluong_nhap[]` lệch phần tử gây **CRASH HTTP 500** (`Undefined array key 1` tại `PhieuNhapController.php:73`). |
| `TC-CMS-01` | Nội dung & CSKH | Thêm bài viết, duyệt bài viết/đánh giá, cập nhật phản hồi liên hệ | `302` | **PASS** | Các thao tác quản trị nội dung hoạt động ổn định (lưu ý phản hồi liên hệ chỉ lưu DB, chưa gửi mail tới khách). |
| `TC-SYS-01` | Quản lý User | Admin tạo tài khoản mới bỏ trống `username` có phần trước `@` trùng `admin` (`admin@testdomain.com`) | `500` | **FAIL** | **CRASH HTTP 500** (`Integrity constraint violation: Duplicate entry 'admin' for key 'users_username_unique'`) tại `UserController.php:43`! |

---

## 6. KẾT QUẢ THỰC THI CHI TIẾT PHA 2: REGRESSION TEST (PLAYWRIGHT)

Thực thi kiểm tra cấu hình và chạy lệnh theo đúng quy trình `/full-test`:
```text
=== CHECK PLAYWRIGHT CONFIG/SPECS ===
(Không tìm thấy file cấu hình playwright.config.* hoặc *.spec.ts / *.spec.js trong dự án)

=== RUN NPX PLAYWRIGHT TEST ===
'npx' is not recognized as an internal or external command, operable program or batch file.
```
- **Đánh giá Pha 2:** Dự án hiện tại chưa thiết lập bộ kiểm thử E2E bằng Playwright (`package.json` chỉ khai báo Vite, Bootstrap, Sass, Tailwind, Axios) và máy trường chưa cài Node.js. Do đó toàn bộ phạm vi kiểm thử E2E giao diện được chuyển sang kiểm tra trực tiếp bằng **Browser Subagent** ở Pha 3.

---

## 7. KẾT QUẢ THỰC THI CHI TIẾT PHA 3: KIỂM THỬ GIAO DIỆN & LUỒNG THỰC TẾ (BROWSER SUBAGENT)

Browser Subagent đã truy cập trực tiếp máy chủ XAMPP tại `http://localhost/laptopshop` và kiểm tra 16 URL/luồng tương tác ở cả 2 kích thước màn hình **Desktop (`1440×900`)** và **Mobile (`375×812`)**:

### 7.1. Kết quả Console, Network & Hình ảnh
- **JavaScript Console Errors / Warnings:** **0 lỗi** (sạch tuyệt đối trên mọi trang).
- **Network Requests (HTTP 4xx / 5xx):** **0 lỗi** (toàn bộ tài nguyên HTML, CSS/JS CDN, hình ảnh sản phẩm/banner/thương hiệu đều trả `200`).
- **Kiểm tra Hình ảnh (`<img>`):** **100% ảnh hiển thị sắc nét** (28 ảnh trên Trang chủ, 9/9 ảnh danh sách SP, 7/7 ảnh chính + ảnh phụ + SP liên quan trên trang Chi tiết MSI Katana 15).
- **Chuyển đổi ảnh phụ (Gallery JS), Bộ lọc, Tìm kiếm, Giỏ hàng & Voucher:**
  - Tìm kiếm `tukhoa=RTX` trả đúng 7 laptop Gaming; bộ lọc khoảng giá & sắp xếp hoạt động mượt.
  - Click ảnh thu nhỏ (`thumb-switch`) đổi ảnh lớn chính xác.
  - Thêm MSI Katana 15 (`24.990.000đ`) vào giỏ → tăng số lượng lên `2` (`49.980.000đ`) → giảm về `1` → áp mã `SINHVIEN500K` giảm đúng `500.000đ` còn `24.490.000đ` → gỡ mã → xóa sản phẩm khỏi giỏ (trả giỏ về trạng thái rỗng sạch sẽ).
  - Truy cập `/admin` khi chưa đăng nhập tự động chuyển hướng về `/admin/login`.

### 7.2. Các lỗi Giao diện (UI/UX) & Bản địa hóa phát hiện trực quan trên Browser
1. **[UI Mobile — Medium] Tràn khung ngang badge tiết kiệm giá trên màn hình điện thoại (`375×812`):**
   - **Vị trí:** `resources/views/frontend/sanpham_chitiet.blade.php:80-84`.
   - **Hiện tượng:** Khối `<div class="d-flex align-items-baseline gap-3">` chứa giá khuyến mãi (`fs-2`), giá gốc gạch ngang (`fs-5`) và `<span class="badge bg-danger">Tiết kiệm 3.000.000đ</span>` thiếu class `flex-wrap`, khiến trên màn hình `375px` nhãn `"Tiết kiệm 3.000.000đ"` bị tràn khỏi mép phải thẻ và sinh thanh cuộn ngang.
2. **[UI Desktop — Low] Hiển thị 2 biểu tượng mũi tên trên thẻ `<select>` bộ lọc:**
   - **Vị trí:** `resources/views/frontend/sanpham.blade.php:31,45,58,69` (`layouts/frontend.blade.php:10`, `layouts/app.blade.php:14` nạp `bootstrap@5.3.8`).
   - **Hiện tượng:** Các ô `<select class="form-select form-select-sm">` hiển thị đồng thời mũi tên SVG của Bootstrap và mũi tên mặc định trình duyệt.
3. **[UI/UX & Localization — Low] Trang Đăng nhập / Đăng ký Khách hàng dùng nhầm Layout Quản trị & nhãn tiếng Anh:**
   - **Vị trí:** `resources/views/auth/login.blade.php:1`, `resources/views/auth/register.blade.php:1`, `resources/views/layouts/app.blade.php:11`, `config/app.php:81`.
   - **Hiện tượng:** Trang `/login` và `/register` của khách hàng kế thừa `layouts.app` (thanh menu đen của Admin), hiển thị tiêu đề tab trình duyệt là **`"Trang quản trị - LaptopShop"`**, đồng thời các nhãn form (`Email Address`, `Password`, `Remember Me`, `Login`, `Forgot Your Password?`) và dòng phân trang (`Showing 1 to 9 of 13 results` trên `/san-pham`) hiển thị bằng tiếng Anh do `APP_LOCALE=en` và thiếu `lang/vi.json`.
4. **[UX — Low] Trùng tham số `tukhoa` giữa Tra cứu Bảo hành và Ô tìm kiếm Laptop trên Header:**
   - **Vị trí:** `resources/views/layouts/frontend.blade.php:58` và `resources/views/frontend/baohanh_tracuu.blade.php:24`.
   - **Hiện tượng:** Khi tra cứu mã bảo hành `/tra-cuu-bao-hanh?tukhoa=BH`, ô tìm kiếm sản phẩm trên thanh điều hướng cũng tự điền chữ `"BH"`.
5. **[Dữ liệu & Copy nhỏ — Low]:**
   - Tên chủ đề bài viết trong CSDL đang lưu dư hậu tố nháp: `"Đánh giá Laptop - text"`.

---

## 8. DANH SÁCH TOÀN BỘ LỖI PHÁT HIỆN & ĐỀ XUẤT KHẮC PHỤC CHI TIẾT

> **Lưu ý tuân thủ `/full-test`:** Toàn bộ danh sách dưới đây là **đề xuất kỹ thuật**, mã nguồn hiện tại chưa bị chỉnh sửa để chờ xác nhận từ bạn.

### Nhóm A — Lỗi Nghiêm trọng & Bảo mật (High / Critical — Ưu tiên sửa ngay)

| Mã lỗi | Mức độ | Mô tả lỗi | File & Dòng lệnh | Đề xuất cách sửa cụ thể |
| :--- | :---: | :--- | :--- | :--- |
| **BUG-01** | **Critical (Bảo mật)** | **Chiếm quyền xem & yêu cầu bảo hành thiết bị người khác qua SĐT hồ sơ:** Khách hàng bất kỳ chỉ cần vào Hồ sơ cá nhân đổi `sodienthoai` trùng với SĐT trên hóa đơn của khách khác là xem được toàn bộ Serial máy và gửi được phiếu yêu cầu bảo hành của người đó. | `app/Http/Controllers/BaoHanhController.php:63-76, 94-105, 131-145`<br>`app/Http/Controllers/KhachHangController.php:347` | Chỉ truy vấn thiết bị/phiếu bảo hành theo `user_id` đã xác thực (`HoaDon.user_id` hoặc `DonHang.user_id`), bỏ điều kiện `orWhere('sodienthoai', $sdtKhach)` chưa xác thực OTP; đồng thời kiểm tra hạn `han_baohanh >= today()` khi gửi yêu cầu online. |
| **BUG-02** | **Critical (Nghiệp vụ)** | **Khóa vĩnh viễn Đơn hàng sau khi Hủy hóa đơn:** Quan hệ `DonHang::HoaDon()` dùng `hasOne` không lọc `trangthai != 'da_huy'`. Khi một hóa đơn bị hủy, `$donhang->HoaDon` vẫn luôn khác `null`, chặn Admin xuất lại hóa đơn mới cũng như chặn hủy/xóa đơn hàng. | `app/Models/DonHang.php:56-59`<br>`app/Http/Controllers/HoaDonController.php:51, 114`<br>`app/Http/Controllers/DonHangController.php:68, 91` | Thêm quan hệ `HoaDonHieuLuc()` có `->where('trangthai', '!=', 'da_huy')` (hoặc kiểm tra `$donhang->HoaDon && $donhang->HoaDon->trangthai !== 'da_huy'`) tại `HoaDonController` và `DonHangController`, đồng thời bỏ ràng buộc `UNIQUE(donhang_id)` cứng nếu cần lập lại HĐ mới. |
| **BUG-03** | **High (Crash 500)** | **Crash HTTP 500 khi tạo/sửa User bỏ trống `username` trùng tiền tố email:** Nếu bỏ trống `username`, hệ thống lấy `Str::before($email, '@')` sau bước validate mà không kiểm tra trùng lặp, gây lỗi SQL `500` nếu tiền tố (VD `admin@...`) đã tồn tại. | `app/Http/Controllers/UserController.php:42-44, 83-85` | Sinh `username` duy nhất bằng vòng lặp `while (User::where('username', $u)->exists())` (giống cách sinh `madonhang`) hoặc validate `username` sau khi chuẩn hóa. Khi sửa user nếu bỏ trống thì giữ nguyên `$orm->username`. |
| **BUG-04** | **High (Crash 500)** | **Crash HTTP 500 khi mảng chi tiết Phiếu nhập kho lệch độ dài:** Validate `sanpham_id`, `soluong_nhap`, `gianhap` chưa ràng buộc cùng kích thước, dẫn tới `Undefined array key` trong `postThem`. | `app/Http/Controllers/PhieuNhapController.php:44-50, 71-74` | Thêm rule `'size:' . count($request->input('sanpham_id', []))` cho `soluong_nhap` và `gianhap`, đồng thời gộp số lượng nếu chọn trùng `sanpham_id` trên nhiều dòng. |
| **BUG-05** | **High (Bảo mật)** | **Rò rỉ thông tin khách hàng (PII) trên trang Tra cứu Bảo hành công khai:** Dùng toán tử `LIKE '%tukhoa%'` không giới hạn độ dài tối thiểu; gõ `"09"` hoặc `"HD"` trả về toàn bộ danh sách SĐT, họ tên, số hóa đơn và Serial của mọi khách hàng. | `app/Http/Controllers/BaoHanhController.php:23-46` | Yêu cầu từ khóa tối thiểu `>= 6` ký tự và đổi sang so khớp chính xác (`=`) theo `serial_number`, `maphieu`, `sohoadon` hoặc `sodienthoai` đầy đủ 10 số, đồng thời che bớt SĐT (`098***4321`) trên giao diện công khai. |
| **BUG-06** | **High (Bảo mật)** | **Thao tác Xóa / Duyệt / Kích hoạt qua phương thức `GET` & XSS:** Toàn bộ route `xoa`, `kichhoat`, `kiemduyet` trong Admin dùng `GET` (dễ dính CSRF qua thẻ ảnh hoặc click nhầm khi tên chứa dấu `'`), và `{!! $sanpham->motasanpham !!}` / `{!! $baiviet->noidung !!}` + `Banner.duongdan` chưa lọc mã độc HTML/`javascript:`. | `routes/web.php:128..258`<br>`resources/views/frontend/sanpham_chitiet.blade.php:126`<br>`resources/views/frontend/baiviet_chitiet.blade.php:55`<br>`app/Http/Controllers/BannerController.php:28, 61` | Chuyển các route `xoa`/`kichhoat`/`kiemduyet` sang `POST`/`DELETE` kèm `@csrf`; dùng `@json(...)` trong `confirm()`; lọc HTML đầu vào CKEditor (HTMLPurifier) và chỉ cho phép `duongdan` bắt đầu bằng `/`, `http://`, `https://`. |
| **BUG-07** | **High (Bảo mật)** | **Thiếu giới hạn đăng nhập sai (Rate Limiting) ở `/admin/login` & tắt kiểm tra SSL Google OAuth:** Cho phép brute-force mật khẩu Admin không giới hạn và `verify => false` trong Guzzle làm mất bảo vệ chống MITM. | `routes/web.php:113`<br>`app/Http/Controllers/Auth/AdminLoginController.php:20-45`<br>`app/Http/Controllers/HomeController.php:543` | Gắn middleware `'throttle:5,1'` vào `POST /admin/login`, trả thông báo lỗi chung không tiết lộ tài khoản khách hàng, và cấu hình `cacert.pem` thay vì đặt `verify => false`. |

---

### Nhóm B — Lỗi Logic Nghiệp vụ, Triển khai & Kiểm thử (Medium)

| Mã lỗi | Mức độ | Mô tả lỗi | File & Dòng lệnh | Đề xuất cách sửa cụ thể |
| :--- | :---: | :--- | :--- | :--- |
| **BUG-08** | **Medium** | **PHPUnit Feature Test bị lỗi 404 do `APP_URL` chứa thư mục con `/laptopshop`:** Làm hỏng toàn bộ `$this->get(...)` khi chạy test tự động. | `phpunit.xml:20-32` | Bổ sung `<env name="APP_URL" value="http://localhost"/>` vào khối `<php>` trong `phpunit.xml`. |
| **BUG-09** | **Medium** | **Thiếu toàn bộ Migration của 20 bảng nghiệp vụ trong Git:** Chỉ có 3 migration gốc của Laravel; clone dự án sang máy mới không thể chạy `php artisan migrate` để dựng CSDL. | `database/migrations/` | Tạo bộ migration đầy đủ cho 20 bảng nghiệp vụ + cập nhật migration `users` và bổ sung `DatabaseSeeder` mẫu. |
| **BUG-10** | **Medium** | **Lệch tổng tiền giữa Đơn hàng và Hóa đơn VAT (+10%):** Khách đặt đơn giá đã niêm yết (`20.000.000đ`), nhưng khi Admin lập hóa đơn mặc định cộng thêm `10% VAT` thành `22.000.000đ`. | `app/Http/Controllers/HoaDonController.php:141-143`<br>`resources/views/admin/hoadon/lap.blade.php:131` | Đặt mặc định VAT `0%` (giá đã gồm VAT) hoặc bóc tách thuế VAT ngược từ giá bán đã bao gồm thuế để `tongthanhtoan` khớp `donhang.tongtien`. |
| **BUG-11** | **Medium** | **Click "Thêm vào giỏ" nhiều lần vượt quá tồn kho & Voucher hết hạn không được gỡ ở trang Giỏ hàng/Thanh toán:** Gây sai lệch kỳ vọng khách hàng trước bước bấm Đặt hàng. | `app/Http/Controllers/HomeController.php:247, 271-289`<br>`app/Http/Controllers/KhachHangController.php:72` | Trong `getGioHang_Them`, kiểm tra `($existingQty + 1) <= min(10, $sanpham->soluong)`. Trong `getGioHang` và `getDatHang`, bổ sung kiểm tra `ngaybatdau`/`ngayketthuc` giống `postApDungMaGiamGia`. |
| **BUG-12** | **Medium** | **Admin hủy đơn hàng không hoàn lại lượt dùng Mã giảm giá & `TinhTrang` cho phép sửa/xóa ID cứng `1..6`:** Khách tự hủy đơn thì được cộng lại lượt voucher, nhưng Admin chuyển trạng thái sang `6` (Đã hủy) thì không cộng lại. | `app/Http/Controllers/DonHangController.php:74-81`<br>`app/Http/Controllers/TinhTrangController.php:41-68` | Hoàn trả `MaGiamGia::increment('soluong')` khi Admin chuyển đơn từ trạng thái khác sang `6`; khóa không cho xóa các ID `tinhtrang` cốt lõi (`1..6`). |
| **BUG-13** | **Medium** | **Đường dẫn ảnh `asset('public/storage/...')` và phơi thư mục gốc trên XAMPP:** Chạy tốt trên `http://localhost/laptopshop`, nhưng sẽ lỗi ảnh 404 nếu chạy `php artisan serve` hoặc VirtualHost trỏ vào `public/`; đồng thời `.htaccess` gốc chưa chặn truy cập `.env`/`composer.json`/`storage/logs`. | 12 file Blade dùng `asset('public/storage/...')`<br>`.htaccess`, `index.php` (root) | Cấu hình VirtualHost trỏ DocumentRoot vào `public/`, chạy `php artisan storage:link` và đổi sang `Storage::url($path)` / `asset('storage/' . $path)` (hoặc chặn truy cập file nhạy cảm trong `.htaccess` gốc). |
| **BUG-14** | **Medium** | **Thiếu kiểm tra khóa ngoại phụ khi xóa User / Sản phẩm / Bài viết & thiếu cột `motasanpham` khi Xuất/Nhập Excel:** `UserController::getXoa` quên kiểm tra `DanhGia`, `BinhLuanBaiViet`, `PhieuBaoHanh`. | `app/Http/Controllers/UserController.php:109-113`<br>`app/Exports/SanPhamExport.php`<br>`app/Imports/SanPhamImport.php` | Bổ sung kiểm tra `DanhGia`, `BinhLuanBaiViet`, `PhieuBaoHanh` trước khi xóa; thêm cột `motasanpham` vào `SanPhamExport` và `SanPhamImport`. |

---

### Nhóm C — Lỗi Giao diện (UI/UX), Responsive & Bản địa hóa (Low)

| Mã lỗi | Mức độ | Mô tả lỗi | File & Dòng lệnh | Đề xuất cách sửa cụ thể |
| :--- | :---: | :--- | :--- | :--- |
| **BUG-15** | **Low (UI Mobile)** | **Tràn ngang badge `"Tiết kiệm ...đ"` trên trang Chi tiết Laptop ở màn hình `375px`:** Làm vỡ khung thẻ giá và xuất hiện thanh cuộn ngang trên điện thoại. | `resources/views/frontend/sanpham_chitiet.blade.php:80` | Đổi `<div class="d-flex align-items-baseline gap-3">` thành `<div class="d-flex flex-wrap align-items-baseline gap-2">`. |
| **BUG-16** | **Low (UI/UX)** | **Trang `/login`, `/register` của Khách hàng dùng layout Admin (`Trang quản trị`) & hiển thị tiếng Anh:** Giao diện thiếu đồng bộ với cửa hàng và phân trang hiện tiếng Anh. | `resources/views/auth/login.blade.php:1`<br>`resources/views/auth/register.blade.php:1`<br>`config/app.php:81` | Chuyển `auth/login`, `auth/register`, `auth/passwords/*` sang `@extends('layouts.frontend')`, đặt `@section('title', ...)` tiếng Việt, đổi `APP_LOCALE=vi` và tạo `lang/vi.json`. |
| **BUG-17** | **Low (UX)** | **Mất dữ liệu bảng nhập kho khi lỗi validation & ẩn lỗi Excel trong Modal đóng:** Khi trùng mã phiếu nhập, bảng sản phẩm động bị xóa trắng về 1 dòng; khi upload file Excel sai định dạng, thông báo lỗi nằm trong `#importModal` đang đóng. | `resources/views/admin/phieunhap/them.blade.php:167`<br>`resources/views/admin/sanpham/danhsach.blade.php:156-182`<br>`resources/views/admin/hangsanxuat/danhsach.blade.php:69-95` | Đọc lại mảng `old('sanpham_id')` để dựng lại các dòng nhập kho khi có lỗi; tự mở lại `#importModal` bằng JS nếu `$errors->has('file_excel')`. |
| **BUG-18** | **Low (PHP 8.5)** | **Cảnh báo Deprecated `PDO::MYSQL_ATTR_SSL_CA` trên PHP 8.5 & hàm SQL `FIELD()` phụ thuộc MySQL:** Gây cảnh báo trên CLI/PHPUnit và không tương thích SQLite khi viết Unit Test. | `config/database.php:61, 81`<br>`BaoHanhController.php:205`, `LienHeController.php:27`, `UserController.php:15` | Dùng `defined('Pdo\Mysql::ATTR_SSL_CA') ? Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA` trong `config/database.php`; đổi `FIELD(...)` sang biểu thức chuẩn `CASE WHEN ... END`. |

---

*Báo cáo được lập tự động và kiểm chứng thực tế trên mã nguồn & CSDL dự án LaptopShop (`DA-LapTopShop_NTH`) — Cam kết giữ nguyên vẹn 100% mã nguồn và dữ liệu gốc.*
