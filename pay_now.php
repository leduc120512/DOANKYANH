<?php 
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  require('admin/inc/db_config.php');
  require('admin/inc/essentials.php');

  session_start();

  if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
    redirect('index.php');
  }

  if(isset($_POST['pay_now']))
  {
    $ORDER_ID = 'ORD_'.$_SESSION['uId'].random_int(11111,9999999);    
    $CUST_ID = $_SESSION['uId'];
    $TXN_AMOUNT = $_SESSION['room']['payment'];

    $frm = filteration($_POST);

    $payment_method = $frm['payment_method'];   // offline | online
    $payment_status = ($payment_method == 'online') 
                      ? 'đang chờ xử lý'         // Admin phải xác nhận
                      : 'đã thanh toán';         // Trả tiền tại quầy

    // INSERT booking_order
    $q1 = "INSERT INTO booking_order
    (`user_id`, `room_id`, `check_in`, `check_out`, `order_id`, `booking_status`,
     `arrival`, `refund`, `trans_amt`, `payment_method`, `payment_status`)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)";

    insert($q1,[
      $CUST_ID,
      $_SESSION['room']['id'],
      $frm['checkin'],
      $frm['checkout'],
      $ORDER_ID,
      'booked',
      0,
      0,
      $TXN_AMOUNT,
      $payment_method,
      $payment_status
    ],'iisssssiiss');

    $booking_id = mysqli_insert_id($con);

    // INSERT booking_details
    $q2 = "INSERT INTO booking_details
    (`booking_id`, `room_name`, `price`, `total_pay`, `user_name`, `phonenum`, `address`)
    VALUES (?,?,?,?,?,?,?)";

    insert($q2,[
      $booking_id,
      $_SESSION['room']['name'],
      $_SESSION['room']['price'],
      $TXN_AMOUNT,
      $frm['name'],
      $frm['phonenum'],
      $frm['address']
    ],'issssss');

    // Nếu là thanh toán online → chuyển sang trang QR
    if($payment_method == "online"){
        $_SESSION['last_order_id'] = $ORDER_ID;
        redirect("qr_payment.php"); 
        exit;
    }
  }

  redirect('bookings.php');
?>
