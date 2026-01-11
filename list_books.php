<?php
$books = json_decode(file_get_contents("../data/books.json"), true);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
</head>
<body>

<h2>DANH SÁCH SÁCH</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Mã</th>
        <th>Tên sách</th>
        <th>Tác giả</th>
        <th>Năm</th>
        <th>Thể loại</th>
        <th>Số lượng</th>
    </tr>

    <?php foreach ($books as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['id']) ?></td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><?= htmlspecialchars($b['year']) ?></td>
        <td><?= htmlspecialchars($b['category']) ?></td>
        <td><?= htmlspecialchars($b['qty']) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="add_book.php">Thêm sách mới</a>

</body>
</html>
