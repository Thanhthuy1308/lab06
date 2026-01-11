<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Phiếu mượn sách</title>
</head>
<body>

<h2>PHIẾU MƯỢN SÁCH</h2>

<form action="borrow_process.php" method="post">
    Mã thành viên:<br>
    <input type="text" name="member_id"><br><br>

    Mã sách:<br>
    <input type="text" name="book_id"><br><br>

    Ngày mượn:<br>
    <input type="date" name="borrow_date"><br><br>

    Số ngày mượn (1–30):<br>
    <input type="number" name="days" min="1" max="30"><br><br>

    <button type="submit">Mượn sách</button>
</form>

</body>
</html>
