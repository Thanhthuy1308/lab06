<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chặn truy cập trực tiếp
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không được truy cập trực tiếp!";
    exit;
}

// Lấy dữ liệu khách
$customerName = trim($_POST['customer_name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$phone  = trim($_POST['phone'] ?? '');

$items    = $_POST['items'] ?? [];
$discount = (int)($_POST['discount'] ?? 0);
$vat      = (int)($_POST['vat'] ?? 0);
$payment  = $_POST['payment'] ?? '';

$errors = [];

/* ---- VALIDATE KHÁCH ---- */
if ($customerName === '') $errors[] = "Họ tên không được trống";
if ($phone === '') $errors[] = "Số điện thoại không được trống";

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email không hợp lệ";
}

/* ---- VALIDATE HÀNG HÓA ---- */
$validItems = [];
$subtotal = 0;

foreach ($items as $item) {
    $name  = trim($item['name'] ?? '');
    $qty   = (int)($item['qty'] ?? 0);
    $price = (int)($item['price'] ?? 0);

    if ($name !== '' && $qty > 0 && $price > 0) {
        $total = $qty * $price;
        $subtotal += $total;

        $validItems[] = [
            "name" => $name,
            "qty" => $qty,
            "price" => $price,
            "total" => $total
        ];
    }
}

if (count($validItems) === 0) {
    $errors[] = "Phải có ít nhất 1 dòng hàng hợp lệ";
}

/* ---- VALIDATE GIẢM GIÁ & VAT ---- */
if ($discount < 0 || $discount > 30) $errors[] = "Giảm giá phải 0–30%";
if ($vat < 0 || $vat > 15) $errors[] = "VAT phải 0–15%";

/* ---- NẾU CÓ LỖI ---- */
if (!empty($errors)) {
    echo "<h3>LỖI</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='invoice_form.php'>Quay lại</a>";
    exit;
}

/* ---- TÍNH TOÁN ---- */
$discountAmount = $subtotal * ($discount / 100);
$afterDiscount  = $subtotal - $discountAmount;
$vatAmount      = $afterDiscount * ($vat / 100);
$totalPayment   = $afterDiscount + $vatAmount;

/* ---- HIỂN THỊ HÓA ĐƠN ---- */
echo "<h2>HÓA ĐƠN BÁN HÀNG</h2>";
echo "<b>Khách:</b> " . htmlspecialchars($customerName) . "<br>";
echo "<b>SĐT:</b> " . htmlspecialchars($phone) . "<br>";
echo "<b>Thanh toán:</b> $payment<br><br>";

echo "<table border='1' cellpadding='5'>";
echo "<tr>
        <th>Mặt hàng</th>
        <th>SL</th>
        <th>Đơn giá</th>
        <th>Thành tiền</th>
      </tr>";

foreach ($validItems as $it) {
    echo "<tr>
            <td>".htmlspecialchars($it['name'])."</td>
            <td>{$it['qty']}</td>
            <td>".number_format($it['price'])."</td>
            <td>".number_format($it['total'])."</td>
          </tr>";
}

echo "</table><br>";

echo "Tạm tính: <b>".number_format($subtotal)."</b><br>";
echo "Giảm giá ($discount%): <b>-".number_format($discountAmount)."</b><br>";
echo "VAT ($vat%): <b>".number_format($vatAmount)."</b><br>";
echo "<h3>TỔNG THANH TOÁN: ".number_format($totalPayment)." VND</h3>";

/* ---- LƯU FILE JSON ---- */
$invoice = [
    "customer" => [
        "name" => $customerName,
        "email" => $email,
        "phone" => $phone
    ],
    "items" => $validItems,
    "subtotal" => $subtotal,
    "discount_percent" => $discount,
    "vat_percent" => $vat,
    "total" => $totalPayment,
    "payment" => $payment,
    "created_at" => date("Y-m-d H:i:s")
];

$filename = "../data/invoices/invoice_" . time() . ".json";
file_put_contents($filename, json_encode($invoice, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<br><i>Đã lưu hóa đơn: $filename</i>";
