<?php
// Bật lỗi để dễ debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chặn truy cập trực tiếp
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không được truy cập trực tiếp!<br>";
    echo "<a href='add_book.php'>Quay lại</a>";
    exit;
}

// Lấy dữ liệu
$id       = trim($_POST['id'] ?? '');
$title    = trim($_POST['title'] ?? '');
$author   = trim($_POST['author'] ?? '');
$year     = (int)($_POST['year'] ?? 0);
$category = $_POST['category'] ?? '';
$qty      = (int)($_POST['qty'] ?? -1);

$errors = [];

// Validate required
if ($id === '')     $errors[] = "Mã sách không được để trống";
if ($title === '')  $errors[] = "Tên sách không được để trống";
if ($author === '') $errors[] = "Tác giả không được để trống";

// Validate năm
$currentYear = date("Y");
if ($year < 1900 || $year > $currentYear) {
    $errors[] = "Năm xuất bản phải từ 1900 đến $currentYear";
}

// Validate số lượng
if ($qty < 0) {
    $errors[] = "Số lượng phải >= 0";
}

// Đọc JSON
$file = "../data/books.json";
if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

$books = json_decode(file_get_contents($file), true);
if (!is_array($books)) {
    $books = [];
}

// Kiểm tra trùng mã sách
foreach ($books as $b) {
    if ($b['id'] === $id) {
        $errors[] = "Mã sách đã tồn tại";
        break;
    }
}

// Nếu có lỗi
if (!empty($errors)) {
    echo "<h3>DANH SÁCH LỖI</h3><ul>";
    foreach ($errors as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul><a href='add_book.php'>Quay lại</a>";
    exit;
}

// Thêm sách
$books[] = [
    "id"       => $id,
    "title"    => $title,
    "author"   => $author,
    "year"     => $year,
    "category" => $category,
    "qty"      => $qty
];

// Lưu JSON
file_put_contents(
    $file,
    json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "<h3>✅ Thêm sách thành công!</h3>";
echo "<a href='list_books.php'>Xem danh sách sách</a>";
