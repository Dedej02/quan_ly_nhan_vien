<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $timeOK = mysqli_real_escape_string($conn, $_POST['timeOK']);
    $timeCheck = mysqli_real_escape_string($conn, $_POST['timeCheck']);
    $iddangkycalam = intval($_POST['iddangkycalam']);
    $hoten = mysqli_real_escape_string($conn, $_COOKIE['hoTen']);

    // Cập nhật thời gian check-in
    $checkinStmt = $conn->prepare("UPDATE luong SET checkin = ? WHERE iddangkycalam = ?");
    $checkinStmt->bind_param('si', $timeCheck, $iddangkycalam);
    $checkinSuccess = $checkinStmt->execute();

    if ($checkinSuccess) {
        $timeCheckIn = new DateTime($timeCheck);
        $timeCheckOk = new DateTime($timeOK);
        $interval = $timeCheckIn->diff($timeCheckOk);

        $minutes = ($interval->h * 60) + $interval->i;

        // Xác định mức phạt và thông báo dựa trên số phút đi muộn
        $penalty = 0;
        $message = '';

        if ($timeCheckIn > $timeCheckOk) {
            if ($minutes > 20 && $minutes <= 30) {
                $penalty = 20000;
            } elseif ($minutes > 15 && $minutes <= 20) {
                $penalty = 15000;
            } elseif ($minutes > 10 && $minutes <= 15) {
                $penalty = 10000;
            } elseif ($minutes > 5 && $minutes <= 10) {
                $penalty = 5000;
            }
            $message = " | $hoten đã Check-In vào lúc $timeCheck và Check-In muộn : $minutes phút | ";
        } else {
            $message = " | $hoten đã Check-In đúng giờ vào lúc $timeCheck | ";
        }

        // Cập nhật mức phạt và ghi chú
        $noteStmt = $conn->prepare("UPDATE luong SET ghichu = CONCAT(IFNULL(ghichu, ''), ?), phat = ? WHERE iddangkycalam = ?");
        $noteStmt->bind_param('sii', $message, $penalty, $iddangkycalam);
        $noteStmt->execute();
        $history = "<b>$hoten</b> đã Check-In";
        mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
        echo json_encode(["status" => "success", "message" => "Check-in thành công"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Thất bại"]);
    }
}
?>
