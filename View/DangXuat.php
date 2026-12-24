<?php
session_start();

require_once __DIR__ . '/../Boundary/ThongTinCaNhanUI.php';
require_once __DIR__ . '/../Config/QuanTriAuth.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST')
{
    header("Location: ../Index.php");
    exit();
}
$token = qInput($_POST, 'token');
$expected = $_SESSION['quanTriToken'] ?? ($_SESSION['accountToken'] ?? '');
if (!in_array($_SESSION['role'] ?? '', ['ADMIN', 'NHANVIEN'], true) &&
    ($expected == '' || !hash_equals($expected, $token)))
{
    http_response_code(403);
    exit('Yêu cầu không hợp lệ.');
}
$ui = new ThongTinCaNhanUI();
$ui->confirmDangXuat();
header("Location: ../Index.php");
exit();
