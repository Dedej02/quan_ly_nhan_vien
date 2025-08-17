<?php
include 'connect.php';

$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
$idNguoiDung = $_COOKIE['idNguoiDung'];
$hoTen = $_COOKIE['hoTen'];

$kiemTraLichLamQuery = mysqli_query($conn, "SELECT * FROM dangkycalam WHERE idnguoidung = $idNguoiDung AND ngaydangky = '$currentDate' ORDER BY idcalam ASC");
if(mysqli_num_rows($kiemTraLichLamQuery) == 1) {
    $lichLamDetail = mysqli_fetch_array($kiemTraLichLamQuery);
    $idDangKyCaLam = $lichLamDetail['ID'];
    $idViTri = $lichLamDetail['idvitri'];
    $idCaLam = $lichLamDetail['idcalam'];
    $luongDetail = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM luong WHERE iddangkycalam = $idDangKyCaLam"));
    $caLamDetail = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM calam WHERE maca = $idCaLam AND idvitri = $idViTri"));
    $timeCheckedIn = $luongDetail["checkin"];
    $timeCheckedOut = $luongDetail["checkout"];
    $daHoanThanh = $luongDetail["dahoanthanh"];
    
    $timeToCheckOut = '00:00:00';
    if(checkCheckEdIn($conn, $idDangKyCaLam)== true) {
        echo "<script>alert('BẠN CHƯA CHECK-IN')</script>";
    }elseif($timeCheckedOut != "00:00:00" || $daHoanThanh == "1"){
        echo "<script>alert('BẠN ĐÃ CHECK-OUT RỒI')</script>";
    }else{
        if($currentTime >= $caLamDetail['thoigianketthuc']){
            $timeToCheckOut = $caLamDetail['thoigianketthuc'];
        }else{
            $timeToCheckOut = $currentTime;
        }
        echo "<script>
        if (confirm('Xác nhận CHECK-OUT!') == true) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'checkoutaction.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // Show the server response (success or error message) in an alert
                alert(xhr.responseText);
            }
        };
                xhr.send('idDangKyCaLam=$idDangKyCaLam&time=$timeToCheckOut');
            } else {
                // Do nothing if the user cancels
            }
        </script>";
        
    }
}else{
        $idDangKyCaLam1 = 0;
        $idCaLam1 = 0;
        $timeToCheckInCa1 = '00:00:00';  // Create DateTime object
        $timeToCheckOutCa1 = '00:00:00';
        $timeCheckEdIn1 = '00:00:00';
        $timeCheckOuted1= '00:00:00';
        $tenCaLam1 = '';
        $daHoanThanh1 = 0;
        $idDangKyCaLam2 = 0;
        $idCaLam2 = 0;
        $timeToCheckInCa2 = '00:00:00';  // Create DateTime object
        $timeToCheckOutCa2 = '00:00:00';
        $tenCaLam2 = '';
        $daHoanThanh2 = 0;
        $timeCheckEdIn2 = '00:00:00';
        $timeCheckOuted2= '00:00:00';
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
            $luongDetails = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM luong WHERE iddangkycalam = " . $row['ID']));
            ${"timeCheckEdIn" . $index} = $luongDetails["checkin"];
            ${"timeCheckOuted" . $index} = $luongDetails["checkout"];
            ${"daHoanThanh" . $index} = $luongDetails["dahoanthanh"];
            $index++;
        }
        $timeCanCheckInCa1 = (new DateTime($timeToCheckInCa1))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
        $timeCanCheckOutCa1 = (new DateTime($timeToCheckOutCa1))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
        $timeCanCheckInCa2 = (new DateTime($timeToCheckInCa2))->sub(new DateInterval('PT30M'))->format('H:i:s');  // Subtract 30 minutes and format
        $timeCanCheckOutCa2 = (new DateTime($timeToCheckOutCa2))->sub(new DateInterval('PT30M'))->format('H:i:s');// Subtract 30 minutes and format
        
        if(($idCaLam2 - $idCaLam1)){
            if($currentTime < $timeToCheckInCa1){
                echo "<script>alert('CHƯA ĐẾN THỜI GIAN CHECKOUT')</script>";
            }else{
                if($currentTime > $timeToCheckInCa1 && $currentTime < $timeToCheckOutCa1){
                   if($timeCheckEdIn1 == '00:00:00'){
                    echo "<script>alert('BẠN CHƯA CHECK-IN $tenCaLam2')</script>";
                   }else{
                    echo "<script>
                    if (confirm('CHƯA ĐẾN GIỜ CHECKOUT CỦA $tenCaLam1. BẠN CÓ MUỐN CHECK-OUT SỚM VÀ TÍNH LƯƠNG NGAY BÂY GIỜ KHÔNG?') == true) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', 'checkoutaction.php', true);
                    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                    xhr.onreadystatechange = function () {
                        if (xhr.readyState == 4 && xhr.status == 200) {
                            // Show the server response (success or error message) in an alert
                            alert(xhr.responseText);
                        }
                    };
                            xhr.send('idDangKyCaLam=$idDangKyCaLam1&time=$currentTime');
                        } else {
                            // Do nothing if the user cancels
                        }
                    </script>";   
                   }    
                }elseif($currentTime > $timeToCheckInCa2 && $currentTime < $timeToCheckOutCa2){
                    
                    if($timeCheckEdIn1 != '00:00:00' && $timeCheckOuted1 == '00:00:00'){
                        echo "<script>
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', 'checkoutaction.php', true);
                        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                        xhr.onreadystatechange = function () {
                            if (xhr.readyState == 4 && xhr.status == 200) {
                                alert('ĐÃ CHECK-OUT $tenCaLam1');
                            }
                        };
                        xhr.send('idDangKyCaLam=" . $idDangKyCaLam1 . "&time=" . $timeCanCheckOutCa1 . "');
                    </script>";
                 
                    }else{}
                    if($timeCheckEdIn2 == '00:00:00'){
                        echo "<script>alert('BẠN CHƯA CHECK-IN $tenCaLam2')</script>";
                       }else{

                        echo "<script>
                        if (confirm('CHƯA ĐẾN GIỜ CHECKOUT CỦA $tenCaLam2. BẠN CÓ MUỐN CHECK-OUT SỚM VÀ TÍNH LƯƠNG NGAY BÂY GIỜ KHÔNG?') == true) {
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', 'checkoutaction.php', true);
                        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                        xhr.onreadystatechange = function () {
                            if (xhr.readyState == 4 && xhr.status == 200) {
                                // Show the server response (success or error message) in an alert
                                alert(xhr.responseText);
                            }
                        };
                                xhr.send('idDangKyCaLam=$idDangKyCaLam2&time=$currentTime');
                            } else {
                                // Do nothing if the user cancels
                            }
                        </script>";   
                       }
                }elseif($currentTime >= $timeCanCheckOutCa2){
                    if($timeCheckEdIn1 != '00:00:00' && $timeCheckOuted1 == '00:00:00'){
                        echo "<script>
                            var xhr = new XMLHttpRequest();
                            xhr.open('POST', 'checkoutaction.php', true);
                            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                            xhr.onreadystatechange = function () {
                                if (xhr.readyState == 4 && xhr.status == 200) {
                                    alert('ĐÃ CHECK-OUT $tenCaLam1');
                                }
                            };
                            xhr.send('idDangKyCaLam=" . $idDangKyCaLam1 . "&time=" . $timeToCheckOutCa1 . "');
                        </script>";
                    }elseif($daHoanThanh1 == 1){
                        echo "<script>alert('$tenCaLam1 ĐÃ CHECK-OUT');</script>";
                    }else{
                        echo "<script>alert('$tenCaLam1 CHƯA CHECK-IN');</script>";
                    }
                    if($timeCheckOuted2 == '00:00:00'){
                        mysqli_query($conn, "UPDATE luong SET checkin = '$timeToCheckInCa2' WHERE iddangkycalam = $idDangKyCaLam2");
                        echo "<script>
                            var xhr = new XMLHttpRequest();
                            xhr.open('POST', 'checkoutaction.php', true);
                            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                            xhr.onreadystatechange = function () {
                                if (xhr.readyState == 4 && xhr.status == 200) {
                                    alert('ĐÃ CHECK-OUT $tenCaLam2');
                                }
                            };
                            xhr.send('idDangKyCaLam=" . $idDangKyCaLam2 . "&time=" . $timeToCheckOutCa2 . "');
                        </script>";
                    }
                    elseif($daHoanThanh2 == 1){
                        echo "<script>alert('$tenCaLam2 ĐÃ CHECK-OUT');</script>";
                    }else{
                        echo "<script>alert('$tenCaLam2 CHƯA CHECK-IN');</script>";
                    }
                }
            }
        }
}

function logHistory($currentTime, $hoTen, $conn)
{
    $message = "<b>$hoTen</b> đã CHECK-OUT vào lúc <b>$currentTime</b>";
    $resultQuery = mysqli_query($conn, query: "INSERT INTO loghistory (history, time) VALUES ('$message', now())");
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
function checkCheckEdIn($conn, $idDangKyCaLam){
    $query = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM luong WHERE iddangkycalam = $idDangKyCaLam"));
    if($query['checkin'] == '00:00:00'){
        return true;//chua checkin
    }else{
        return false;//da checkin
    }
}
?>
