<?php

include 'connect.php';
$currentTime = date("H:i:s");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $timeCheck = mysqli_real_escape_string($conn, $_POST['timeCheck']);
    $iddangkycalam = intval($_POST['iddangkycalam']);
    $hoten = mysqli_real_escape_string($conn, $_COOKIE['hoTen']);

    $message = " | $hoten đã Check-Out vào lúc $currentTime | ";

    $query = "
    UPDATE luong 
    SET checkout = '$timeCheck', 
        dahoanthanh = 1,
        ghichu = CONCAT(IFNULL(ghichu, ''), '$message') 
    WHERE iddangkycalam = $iddangkycalam";
    
    
    $checkin = mysqli_query($conn, $query);
    
    
    $history = "<b>$hoten</b> đã Check-Out";
    mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");


    if ($checkin) {
        echo json_encode(["status" => "success", "message" => "Check-Out thành công"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Thất bại"]);
    }
}

?>
