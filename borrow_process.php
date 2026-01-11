<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chặn truy cập trực tiếp
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không được truy cập trực tiếp!";
    exit;
}

$memberId   = trim($_POST['member_id'] ?? '');
$bookId     = trim($_POST['book_id'] ?? '');
$borrowDate = $_POST['borrow_date'] ?? '';
$days       = (int)($_POST['days'] ?? 0);

$errors = [];

/* ---- KIỂM TRA THÀNH VIÊN (CSV) ---- */
$membersFile = "../data/members.csv";
$memberExists = false;

if (($handle = fopen($membersFile, "r")) !== false) {
    while (($row = fgetcsv($handle)) !== false) {
        // Dùng SĐT làm mã TV (theo bài 1)
        if ($row[2] === $memberId) {
            $memberExists = true;
            break;
        }
    }
    fclose($handle);
}

if (!$memberExists) $errors[] = "Mã thành viên không tồn tại";

/* ---- KIỂM TRA SÁCH (JSON) ---- */
$booksFile = "../data/books.json";
$books = json_decode(file_get_contents($booksFile), true);

$bookIndex = -1;
foreach ($books as $i => $b) {
    if ($b['id'] === $bookId) {
        $bookIndex = $i;
        break;
    }
}

if ($bookIndex === -1) {
    $errors[] = "Mã sách không tồn tại";
} elseif ($books[$bookIndex]['qty'] <= 0) {
    $errors[] = "Sách đã hết";
}

/* ---- VALIDATE KHÁC ---- */
if ($borrowDate === '') $errors[] = "Chưa chọn ngày mượn";
if ($days < 1 || $days > 30) $errors[] = "Số ngày mượn phải 1–30";

/* ---- NẾU CÓ LỖI ---- */
if (!empty($errors)) {
    echo "<h3>LỖI</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='borrow_form.php'>Quay lại</a>";
    exit;
}

/* ---- GHI PHIẾU MƯỢN ---- */
$borrowsFile = "../data/borrows.json";
$borrows = json_decode(file_get_contents($borrowsFile), true);

$borrowId = "PM" . time();
$returnDate = date("Y-m-d", strtotime("$borrowDate +$days days"));

$borrows[] = [
    "borrow_id" => $borrowId,
    "member_id" => $memberId,
    "book_id"   => $bookId,
    "borrow_date" => $borrowDate,
    "return_date" => $returnDate,
    "status" => "Đang mượn"
];

file_put_contents($borrowsFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

/* ---- TRỪ SỐ LƯỢNG SÁCH ---- */
$books[$bookIndex]['qty']--;
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>✅ Mượn sách thành công</h3>";
echo "Mã phiếu: $borrowId<br>";
echo "<a href='borrow_form.php'>Mượn tiếp</a>";
