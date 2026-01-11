<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không được truy cập trực tiếp!";
    exit;
}

$borrowId   = trim($_POST['borrow_id'] ?? '');
$returnDate = $_POST['return_date'] ?? '';

$errors = [];

$borrowsFile = "../data/borrows.json";
$borrows = json_decode(file_get_contents($borrowsFile), true);

$found = -1;
foreach ($borrows as $i => $b) {
    if ($b['borrow_id'] === $borrowId && $b['status'] === "Đang mượn") {
        $found = $i;
        break;
    }
}

if ($found === -1) $errors[] = "Phiếu không tồn tại hoặc đã trả";
if ($returnDate === '') $errors[] = "Chưa chọn ngày trả";

if (!empty($errors)) {
    echo "<h3>LỖI</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='return_form.php'>Quay lại</a>";
    exit;
}

/* ---- CẬP NHẬT TRẠNG THÁI ---- */
$borrows[$found]['status'] = "Đã trả";
$borrows[$found]['return_actual'] = $returnDate;


file_put_contents($borrowsFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

/* ---- CỘNG LẠI SỐ LƯỢNG SÁCH ---- */
$booksFile = "../data/books.json";
$books = json_decode(file_get_contents($booksFile), true);

foreach ($books as &$bk) {
    if ($bk['id'] === $borrows[$found]['book_id']) {
        $bk['qty']++;
        break;
    }
}
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>✅ Trả sách thành công</h3>";
echo "Mã phiếu: $borrowId<br>";
echo "<a href='return_form.php'>Trả tiếp</a>";
