<?php
session_start();
require('admin/inc/db_config.php');

if(!isset($_SESSION['last_order_id'])){
    die("Không tìm thấy mã đơn hàng!");
}

$order_id = $_SESSION['last_order_id'];

$query = "SELECT booking_id, check_in, check_out, trans_amt 
          FROM booking_order 
          WHERE order_id = '$order_id'
          LIMIT 1";

$res = mysqli_query($con, $query);

if(mysqli_num_rows($res) == 0){
    die("Không tìm thấy thông tin đơn hàng!");
}

$data = mysqli_fetch_assoc($res);

$checkin   = $data['check_in'];
$checkout  = $data['check_out'];
$total_pay = number_format($data['trans_amt']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Thanh toán QR</title>

  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f7f7;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        width: 420px;
        background: #fff;
        padding: 25px 30px;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.12);
        text-align: center;
    }

    h2 {
        margin-bottom: 10px;
        font-size: 26px;
        color: #333;
    }

    .qr-box {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 12px;
        margin: 15px 0;
        border: 1px solid #ddd;
    }

    .qr-box img {
        width: 230px;
    }

    .info-box {
        text-align: left;
        margin-top: 15px;
        background: #f3f3f3;
        padding: 15px 20px;
        border-radius: 12px;
        font-size: 17px;
        line-height: 28px;
    }

    button {
        margin-top: 20px;
        padding: 12px 25px;
        background: #0066ff;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background: #004cd1;
    }

    p.note {
        margin-top: 15px;
        font-size: 15px;
        color: #555;
    }

  </style>
</head>

<body>

<div class="container">
    <h2>Thanh toán qua QR</h2>
    <p>Vui lòng quét mã QR bên dưới để thanh toán.</p>

    <div class="qr-box">
        <img src="images/qrcodee.jpg" alt="QR Code">
    </div>

    <div class="info-box">
        <p><b>Mã đơn hàng:</b> <?= $order_id ?></p>
        <p><b>Ngày nhận phòng:</b> <?= $checkin ?></p>
        <p><b>Ngày trả phòng:</b> <?= $checkout ?></p>
        <p><b>Số tiền cần thanh toán:</b> <?= $total_pay ?> VNĐ</p>
    </div>

    <form method="POST">
        <button name="done">Tôi đã thanh toán</button>
    </form>

    <p class="note">Sau khi thanh toán, admin sẽ xác nhận trong vài phút.</p>
</div>

<?php
if(isset($_POST["done"])){
    echo "<script>
            alert('Cảm ơn bạn! Admin sẽ xác nhận trong vài phút.');
            window.location='bookings.php';
          </script>";
}
?>
<script>
window.addEventListener("scroll", function () {
  let navbar = document.querySelector(".custom-navbar");

  if (window.scrollY > 80) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});
</script>
</body>
</html>
