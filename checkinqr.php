<img style="max-width: 100%;" src="https://scontent.fhan14-2.fna.fbcdn.net/v/t39.30808-6/435080401_1566167607515497_7539479349132266239_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=cc71e4&_nc_ohc=oh7naM8H-5kQ7kNvgHD4viE&_nc_ht=scontent.fhan14-2.fna&_nc_gid=AMNUZbx-uMHmdf-U6xoWEGO&oh=00_AYDBTKScDls8aURfhYaWRDHp6wTkY53elZN6XVLXsoFoEw&oe=6703DC72"/>

<?php

include 'connect.php';

$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
$idNguoiDung = $_COOKIE['idNguoiDung'];
$hoTen = $_COOKIE['hoTen'];

$kiemTraLichLamQuery = mysqli_query($conn, "SELECT * FROM dangkycalam WHERE idnguoidung = $idNguoiDung AND ngaydangky = '$currentDate' ORDER BY idcalam ASC");
if (mysqli_num_rows($kiemTraLichLamQuery) > 0) {
    if (mysqli_num_rows($kiemTraLichLamQuery) == 1) {
        $lichLam = mysqli_fetch_array($kiemTraLichLamQuery);
        $idDangKyCaLam = $lichLam['ID'];
        $idViTri = $lichLam['idvitri'];
        $idCaLam = $lichLam['idcalam'];
        $timeOfCaLam = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM calam WHERE maca = $idCaLam AND idvitri = $idViTri"));
        $timeToCheckIn = $timeOfCaLam['thoigianbatdau']; //thoi gian bat dau ca lam
        $timeToCheckOut = $timeOfCaLam['thoigianketthuc']; // thoi gian ket thuc ca lam
        //format time to caculate time to checkin
        $formatTimeToCheckIn = new DateTime(datetime: $timeToCheckIn);
       
        $timeToCheckIn = $formatTimeToCheckIn->format('H:i:s'); // xac nhan lai thoi gian checkin
        $timeCanCheckInBefore30Minute = $formatTimeToCheckIn->sub(new DateInterval('PT30M'))->format('H:i:s');
        //format time to caculate time to checkout
        $formatTimeToCheckOut = new DateTime(datetime: $timeToCheckOut);
        $timeToCheckOut = $formatTimeToCheckOut->format('H:i:s'); // xac nhan lai thoi gian checkout

        if ($currentTime >= $timeCanCheckInBefore30Minute && $currentTime <= $timeToCheckOut) {
            $checkInEd = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM luong WHERE iddangkycalam = $idDangKyCaLam"));
            if($checkInEd['checkin'] == '00:00:00'){
                if ($currentTime <= $timeToCheckIn) {
                    $message = " | $hoTen đã Check-In vào lúc $timeToCheckIn | ";
                    $checkInAction = mysqli_query($conn, "UPDATE luong SET checkin = '$timeToCheckIn',ghichu = CONCAT(IFNULL(ghichu, ''), '$message') WHERE iddangkycalam = $idDangKyCaLam");
                    if($checkInAction){
                        echo "<script>alert('Check-In thành công')</script>";
                        logHistory($currentTime, $hoTen, $conn);
                    }
                }elseif($currentTime > $timeToCheckIn){
                    $roundedTime = roundCheckinTime($currentTime);
                    $message = " | $hoTen đã Check-In vào lúc $roundedTime | ";
                    $checkInAction = mysqli_query($conn, "UPDATE luong SET checkin = '$roundedTime',ghichu = CONCAT(IFNULL(ghichu, ''), '$message') WHERE iddangkycalam = $idDangKyCaLam");
                    if($checkInAction){
                        echo "<script>alert('Check-In thành công')</script>";
                        logHistory($currentTime, $hoTen, $conn);
                    }
                }
            }else{
                echo "<script>alert('Bạn đã CHECK-IN lúc " . $checkInEd['checkin'] . "')</script>";
            }
        } elseif ($currentTime < $timeCanCheckInBefore30Minute) {
            echo "<script>alert('Chưa đến thời gian CHECK-IN')</script>";
        } else {
            echo "<script>alert('Ca làm đã kết thúc')</script>";
        }
    } elseif (mysqli_num_rows($kiemTraLichLamQuery) >= 2) {
        $idDangKyCaLam1 = 0;
        $idCaLam1 = 0;
        $timeToCheckInCa1 = '00:00:00';  // Create DateTime object
        $timeToCheckOutCa1 = '00:00:00';
        $tenCaLam1 = '';
        $idDangKyCaLam2 = 0;
        $idCaLam2 = 0;
        $timeToCheckInCa2 = '00:00:00';  // Create DateTime object
        $timeToCheckOutCa2 = '00:00:00';
        $tenCaLam2 = '';
        $index = 1;
        while($row = mysqli_fetch_array($kiemTraLichLamQuery)){
            ${"idDangKyCaLam" . $index} = $row["ID"];
            ${"idCaLam" . $index} = $row["idcalam"];
            $idVT =  $row["idvitri"];
            $idCL = $row['idcalam'];
               
            $timeWorking = mysqli_fetch_array(mysqli_query($conn, 
                "SELECT * FROM calam WHERE maca = $idCL AND idvitri = $idVT"
            ));
            ${"timeToCheckInCa" . $index} = $timeWorking["thoigianbatdau"];
            ${"timeToCheckOutCa" . $index} = $timeWorking["thoigianketthuc"];
            ${"tenCaLam" . $index} = $timeWorking["tencalam"];
            $index++;
        }
        $timeCanCheckInCa1 = (new DateTime(datetime: $timeToCheckInCa1))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
        $timeCanCheckOutCa1 = (new DateTime($timeToCheckOutCa1))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
        $timeCanCheckInCa2 = (new DateTime($timeToCheckInCa2))->sub(new DateInterval('PT30M'))->format('H:i:s');  // Subtract 30 minutes and format
        $timeCanCheckOutCa2 = (new DateTime($timeToCheckOutCa2))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
       
            if($currentTime >= $timeCanCheckInCa1 && $currentTime < $timeCanCheckOutCa1){//checkin ca1
                if(checkCheckEdIn($conn, $idDangKyCaLam1) == true){
                    $roundedTime = roundCheckinTime($currentTime);
                    $checkinAction = mysqli_query($conn,"UPDATE luong SET checkin = '$roundedTime' WHERE iddangkycalam = $idDangKyCaLam1");
                    if($checkinAction){
                        echo "<script>alert('Check-In thành công')</script>";
                        logHistory($currentTime, $hoTen, $conn);
                    }
                }else{
                    echo "<script>alert('$tenCaLam1 đã CHECK-IN rồi nhé <3')</script>";
                }
            }elseif($currentTime >= $timeCanCheckInCa2 && $currentTime < $timeCanCheckOutCa2){
                if(checkCheckEdIn($conn, $idDangKyCaLam2) == true){
                    $roundedTime = roundCheckinTime($currentTime);
                    $checkinAction = mysqli_query($conn,"UPDATE luong SET checkin = '$roundedTime' WHERE iddangkycalam = $idDangKyCaLam2");
                    if($checkinAction){
                        echo "<script>alert('Check-In thành công')</script>";
                        logHistory($currentTime, $hoTen, $conn);
                    }
                }else{
                    echo "<script>alert('$tenCaLam2 đã CHECK-IN rồi nhé <3')</script>";
                }
            }else{
                echo "<script>alert('CHƯA ĐẾN THỜI GIAN CHECK-IN')</script>";
            }
       
    }
} else {
    echo "<script>alert('Hôm nay không có ca làm!!!')</script>";
}

function roundCheckinTime($currentTime) {
    // Chuyển đổi thời gian hiện tại thành giây tính từ 00:00:00
    $timeInSeconds = strtotime($currentTime);
    
    // Lấy giờ và phút từ thời gian hiện tại
    $hour = date("H", $timeInSeconds);
    $minute = date("i", $timeInSeconds);

    // Quy tắc làm tròn
    if ($minute < 23) {
        $roundedTime = "$hour:00:00";
    } elseif ($minute >= 23 && $minute < 53) {
        $roundedTime = "$hour:30:00";
    } else {
        // Làm tròn lên giờ tiếp theo
        $nextHour = $hour + 1;
        $roundedTime = "$nextHour:00:00";
    }

    return $roundedTime;
}
function logHistory($currentTime, $hoTen, $conn) {
    $message = "<b>$hoTen</b> đã CHECK-IN vào lúc <b>$currentTime</b>";
    $resultQuery = mysqli_query($conn, query: "INSERT INTO loghistory (history, time) VALUES ('$message', now())");
}
function checkCheckEdIn($conn, $idDangKyCaLam){
    $query = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM luong WHERE iddangkycalam = $idDangKyCaLam"));
    if($query['checkin'] == '00:00:00'){
        return true;//chua checkin
    }else{
        return false;//da checkin
    }
}
?>
