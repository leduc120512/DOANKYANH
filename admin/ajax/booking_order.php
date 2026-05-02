<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// LẤY DANH SÁCH ĐƠN
if(isset($_POST['get_bookings']))
{
    $q = "SELECT bo.*, r.name AS room_name, u.name AS user_name, u.phonenum
          FROM booking_order bo
          JOIN rooms r ON bo.room_id = r.id
          JOIN user_cred u ON bo.user_id = u.id
          ORDER BY bo.booking_id DESC";

    $res = mysqli_query($con, $q);

    $data = "";
    $i = 1;

    while($row = mysqli_fetch_assoc($res))
    {
        // QR image
        $qr_img = "Không có";


        // Status
        $status = "<span class='badge bg-warning'>Chưa xác nhận</span>";

        if($row['payment_status'] == "Success"){
            $status = "<span class='badge bg-success'>Đã thanh toán</span>";
        }

        // Button
        $btn = "<button onclick='confirm_booking($row[booking_id])'
                class='btn btn-primary btn-sm shadow-none'>
                Xác nhận
                </button>";

        if($row['payment_status'] == "Success"){
            $btn = "";
        }

        $data .= "
            <tr>
                <td>$i</td>
                <td>$row[user_name]</td>
                <td>$row[phonenum]</td>
                <td>$row[room_name]</td>
                <td>$row[check_in]</td>
                <td>$row[check_out]</td>
                <td>".number_format($row['trans_amt'])." VND</td>
                <td>$qr_img</td>
                <td>$status</td>
                <td>$btn</td>
            </tr>
        ";

        $i++;
    }

    echo $data;
    exit;
}



// ADMIN XÁC NHẬN THANH TOÁN
if(isset($_POST['confirm_booking']))
{
    $id = $_POST['id'];

    $q = "UPDATE booking_order 
          SET payment_status='Success' 
          WHERE booking_id=?";

    if(update($q, [$id], 'i')){
        echo 1;
    } else {
        echo 0;
    }
}
?>
