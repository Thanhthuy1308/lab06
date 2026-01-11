<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sách</title>
</head>
<body>

<h2>THÊM SÁCH VÀO THƯ VIỆN</h2>

<form action="process_book.php" method="post">

    Mã sách:<br>
    <input type="text" name="id"><br><br>

    Tên sách:<br>
    <input type="text" name="title"><br><br>

    Tác giả:<br>
    <input type="text" name="author"><br><br>

    Năm xuất bản:<br>
    <input type="number" name="year"><br><br>

    Thể loại:<br>
    <select name="category">
        <option value="Giáo trình">Giáo trình</option>
        <option value="Kỹ năng">Kỹ năng</option>
        <option value="Văn học">Văn học</option>
        <option value="Khoa học">Khoa học</option>
        <option value="Khác">Khác</option>
    </select><br><br>

    Số lượng:<br>
    <input type="number" name="qty"><br><br>

    <button type="submit">Thêm sách</button>

</form>

</body>
</html>
