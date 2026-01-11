<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thẻ thư viện</title>
</head>
<body>

<h2>ĐĂNG KÝ THẺ THƯ VIỆN</h2>

<form action="member_result.php" method="post">

    Họ tên:<br>
    <input type="text" name="fullname">
    <br><br>

    Email:<br>
    <input type="email" name="email">
    <br><br>

    Số điện thoại:<br>
    <input type="text" name="phone">
    <br><br>

    Ngày sinh:<br>
    <input type="date" name="dob">
    <br><br>

    Giới tính:<br>
    <input type="radio" name="gender" value="Nam"> Nam
    <input type="radio" name="gender" value="Nữ"> Nữ
    <input type="radio" name="gender" value="Khác"> Khác
    <br><br>

    Địa chỉ:<br>
    <textarea name="address" rows="4" cols="30"></textarea>
    <br><br>

    <button type="submit">Đăng ký</button>
    <button type="reset">Reset</button>

</form>

</body>
</html>
