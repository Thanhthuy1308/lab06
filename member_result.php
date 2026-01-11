<?php
// Chặn truy cập trực tiếp
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không được truy cập trực tiếp!<br>";
    echo "<a href='register_member.php'>Quay lại form</a>";
    exit;
}

// Lấy dữ liệu an toàn
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$dob      = $_POST['dob'] ?? '';
$gender   = $_POST['gender'] ?? '';
$address  = trim($_POST['address'] ?? '');

$errors = [];

// Validate required
if ($fullname === '') $errors[] = "Họ tên không được để trống";
if ($email === '')    $errors[] = "Email không được để trống";
if ($phone === '')    $errors[] = "Số điện thoại không được để trống";
if ($dob === '')      $errors[] = "Ngày sinh không được để trống";

// Validate email
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email không đúng định dạng";
}

// Validate số điện thoại (9–11 số)
if ($phone !== '' && !preg_match('/^[0-9]{9,11}$/', $phone)) {
    $errors[] = "Số điện thoại phải gồm 9–11 chữ số";
}

// Nếu có lỗi
if (!empty($errors)) {
    echo "<h3>DANH SÁCH LỖI</h3><ul>";
    foreach ($errors as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul>";
    echo "<a href='register_member.php'>Quay lại form</a>";
    exit;
}

// Lưu vào CSV
$file = fopen("../data/members.csv", "a");
fputcsv($file, [$fullname, $email, $phone, $dob, $gender, $address]);
fclose($file);

// Hiển thị kết quả (chống XSS)
echo "<h2>ĐĂNG KÝ THÀNH CÔNG</h2>";
echo "Họ tên: " . htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') . "<br>";
echo "Email: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "<br>";
echo "SĐT: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "<br>";
echo "Ngày sinh: " . htmlspecialchars($dob, ENT_QUOTES, 'UTF-8') . "<br>";
echo "Giới tính: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "<br>";
echo "Địa chỉ: " . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "<br>";
