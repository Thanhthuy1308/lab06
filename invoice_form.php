<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn bán hàng</title>
</head>
<body>

<h2>HÓA ĐƠN BÁN HÀNG MINI</h2>

<form action="invoice_process.php" method="post">

<h3>Thông tin khách hàng</h3>
Họ tên:<br>
<input type="text" name="customer_name"><br><br>

Email (không bắt buộc):<br>
<input type="email" name="email"><br><br>

Số điện thoại:<br>
<input type="text" name="phone"><br><br>

<h3>Danh sách hàng hóa</h3>

<?php for ($i = 0; $i < 3; $i++): ?>
    <b>Dòng <?= $i+1 ?></b><br>
    Tên hàng:
    <input type="text" name="items[<?= $i ?>][name]">
    SL:
    <input type="number" name="items[<?= $i ?>][qty]" min="0">
    Đơn giá:
    <input type="number" name="items[<?= $i ?>][price]" min="0">
    <br><br>
<?php endfor; ?>

Giảm giá (%):<br>
<input type="number" name="discount" min="0" max="30" value="0"><br><br>

VAT (%):<br>
<input type="number" name="vat" min="0" max="15" value="0"><br><br>

Phương thức thanh toán:<br>
<input type="radio" name="payment" value="Tiền mặt" checked> Tiền mặt
<input type="radio" name="payment" value="Chuyển khoản"> Chuyển khoản
<br><br>

<button type="submit">Tạo hóa đơn</button>

</form>

</body>
</html>
