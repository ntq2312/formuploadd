
<?php
// Xử lý khi người dùng submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $invoiceId = $_POST['invoice_id'];
    $payFor = $_POST['pay_for'] ?? [];
    $note = $_POST['note'];

    // Xử lý upload ảnh
    $uploadPath = '';
    if ($_FILES['receipt']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir);
        $uploadPath = $uploadDir . basename($_FILES['receipt']['name']);
        move_uploaded_file($_FILES['receipt']['tmp_name'], $uploadPath);
    }

    // Hiển thị lại thông tin
    echo "<h2>Thông tin đã nhập:</h2>";
    echo " Họ tên: $firstName $lastName<br>";
    echo " Email: $email<br>";
    echo " Invoice ID: $invoiceId<br>";
    echo " Pay for: " . implode(', ', $payFor) . "<br>";
    echo " Ghi chú: $note<br>";
    if ($uploadPath) {
        echo " Ảnh biên nhận:<br><img src='$uploadPath' width='200'><br>";
    }
    echo "<hr>";
}
?>

<!-- Giao diện form đúng mẫu -->
<h2>Payment Receipt Upload Form</h2>
<form method="post" enctype="multipart/form-data">
    <label>First Name:</label>
    <input type="text" name="first_name" required>

    <label>Last Name:</label>
    <input type="text" name="last_name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Invoice ID:</label>
    <input type="text" name="invoice_id" required><br><br>

    <b>Pay For:</b><br>
    <input type="checkbox" name="pay_for[]" value="15K Category"> 15K Category<br>
    <input type="checkbox" name="pay_for[]" value="35K Category"> 35K Category<br>
    <input type="checkbox" name="pay_for[]" value="55K Category"> 55K Category<br>
    <input type="checkbox" name="pay_for[]" value="75K Category"> 75K Category<br>
    <input type="checkbox" name="pay_for[]" value="116K Category"> 116K Category<br>
    <input type="checkbox" name="pay_for[]" value="Shuttle One Way"> Shuttle One Way<br>
    <input type="checkbox" name="pay_for[]" value="Shuttle Two Ways"> Shuttle Two Ways<br>
    <input type="checkbox" name="pay_for[]" value="Training Cap Merchandise"> Training Cap Merchandise<br>
    <input type="checkbox" name="pay_for[]" value="Compressport T-Shirt Merchandise"> Compressport T-Shirt Merchandise<br>
    <input type="checkbox" name="pay_for[]" value="Buf Merchandise"> Buf Merchandise<br>
    <input type="checkbox" name="pay_for[]" value="Other"> Other<br><br>

    <label>Please upload your payment receipt:</label><br>
    <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.gif" required><br><br>

    <label>Additional Information:</label><br>
    <textarea name="note" rows="4" cols="50"></textarea><br><br>

    <input type="submit" value="Submit">
</form>
