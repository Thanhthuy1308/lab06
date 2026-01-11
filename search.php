<?php
// Bật lỗi khi debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lấy dữ liệu GET an toàn
$kw        = trim($_GET['kw'] ?? '');
$category  = $_GET['category'] ?? 'all';
$year_from = (int)($_GET['year_from'] ?? 0);
$year_to   = (int)($_GET['year_to'] ?? 0);

// Đọc dữ liệu sách
$booksFile = "../data/books.json";
$books = [];

if (file_exists($booksFile)) {
    $books = json_decode(file_get_contents($booksFile), true);
    if (!is_array($books)) $books = [];
}

// Lọc dữ liệu
$results = [];

foreach ($books as $b) {

    // Lọc theo từ khóa (tên sách hoặc tác giả)
    if ($kw !== '') {
        $text = strtolower($b['title'] . ' ' . $b['author']);
        if (strpos($text, strtolower($kw)) === false) {
            continue;
        }
    }

    // Lọc theo thể loại
    if ($category !== 'all' && $b['category'] !== $category) {
        continue;
    }

    // Lọc theo năm từ - đến
    if ($year_from > 0 && $b['year'] < $year_from) {
        continue;
    }
    if ($year_to > 0 && $b['year'] > $year_to) {
        continue;
    }

    $results[] = $b;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sách</title>
</head>
<body>

<h2>TÌM KIẾM SÁCH</h2>

<form method="get">
    Từ khóa:
    <input type="text" name="kw"
           value="<?= htmlspecialchars($kw, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>

    Thể loại:
    <select name="category">
        <option value="all">-- Tất cả --</option>
        <?php
        $cats = ["Giáo trình","Kỹ năng","Văn học","Khoa học","Khác"];
        foreach ($cats as $c) {
            $selected = ($category === $c) ? "selected" : "";
            echo "<option value='$c' $selected>$c</option>";
        }
        ?>
    </select>
    <br><br>

    Năm từ:
    <input type="number" name="year_from" value="<?= htmlspecialchars($year_from) ?>">
    đến
    <input type="number" name="year_to" value="<?= htmlspecialchars($year_to) ?>">
    <br><br>

    <button type="submit">Search</button>
</form>

<hr>

<?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($kw !== '' || $category !== 'all' || $year_from || $year_to)): ?>

    <h3>KẾT QUẢ TÌM KIẾM</h3>

    <?php if (empty($results)): ?>
        <p><b>Không có kết quả phù hợp</b></p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>Mã</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Năm</th>
                <th>Thể loại</th>
                <th>Số lượng</th>
            </tr>

            <?php foreach ($results as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['title']) ?></td>
                <td><?= htmlspecialchars($r['author']) ?></td>
                <td><?= htmlspecialchars($r['year']) ?></td>
                <td><?= htmlspecialchars($r['category']) ?></td>
                <td><?= htmlspecialchars($r['qty']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
