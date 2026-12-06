<?php
declare(strict_types=1);

require __DIR__ . '/Resources/bootstrap.php';

$page = (string)($_GET['page'] ?? 'home');

try {
    $db = Database::connect();

    switch ($page) {
        case 'home':
            $user = empty($_SESSION['accountId']) ? null : Auth::current($db);
            $homeProducts = array_slice((new Product($db))->getBestSelling(), 0, 8);
            require __DIR__ . '/Views/index.php';
            break;

        case 'news':
            $user = empty($_SESSION['accountId']) ? null : Auth::current($db);
            require __DIR__ . '/Views/news.php';
            break;

        case 'compare':
            (new SanPhamUI($db))->compareProducts();
            break;

        case 'products':
            (new SanPhamUI($db))->selectProduct();
            break;

        case 'detail':
            (new ChiTietSanPhamUI($db))->selectProductDetail((string)($_GET['id'] ?? ''));
            break;

        case 'cart':
            (new GioHangUI($db))->selectGioHang();
            break;

        case 'checkout':
            (new DatHangUI($db))->selectDatHang();
            break;

        case 'login':
            (new DangNhapUI($db))->selectDangNhap();
            break;

        case 'register':
            (new DangKyUI($db))->selectDangKy();
            break;

        case 'logout':
            (new ThongTinCaNhanUI($db))->selectDangXuat();
            break;

        case 'password':
            (new DoiMatKhauUI($db))->show();
            break;

        case 'profile':
            (new ThongTinCaNhanUI($db))->selectAvatar();
            break;

        case 'orders':
            (new LichSuDonHangUI($db))->selectLichSuDonHang();
            break;

        case 'sales-orders':
            (new QuanLyDonHangUI($db))->selectListOrder();
            break;

        case 'warranty':
            (new TraCuuBaoHanhUI($db))->selectTraCuuBaoHanh();
            break;

        case 'categories':
            (new QuanLyDanhMucUI($db))->selectThemDanhMuc();
            break;

        case 'manage-products':
            (new QuanLySanPhamUI($db))->selectThemSanPham();
            break;

        case 'invoices':
            (new QuanLyHoaDonUI($db))->selectTraCuuDonHang();
            break;

        case 'revenue':
            (new DoanhThuUI($db))->selectBaoCaoDoanhThu();
            break;

        case 'employees':
            (new QuanLyTaiKhoanNhanVienUI($db))->selectThemNhanVien();
            break;

        case 'activity':
            (new QuanLyHoatDongUI($db))->selectBaoCaoHoatDong();
            break;

        case 'dashboard':
            $user = Auth::current($db);
            if (!$user) {
                Auth::redirect('login');
            }
            if ($user['permission'] === 'customer') {
                Auth::redirect('home');
            }
            require __DIR__ . '/Views/dashboard.php';
            break;

        case 'admin':
        case 'sales':
        case 'catalog':
        case 'accounting':
        case 'customer':
            $user = Auth::requirePermission($db, $page);
            if ($page === 'customer') {
                Auth::redirect('home');
            }
            require __DIR__ . '/Views/dashboard.php';
            break;

        default:
            http_response_code(404);
            echo 'Không tìm thấy trang.';
            break;
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(503);
    echo 'Không thể xử lý dữ liệu. Kiểm tra kết nối MySQL và cấu hình CSDL.';
}
