<?php
include 'connect.php';

$now = new DateTime();
$dateString = $now->format('Y-m-d');
$hourString = $now->format('H:i:s');
function generateTimeOptions($interval = 30, $hoursLimit = 3) {
    $options = '';
    
    // Iterate through the specified hours limit in 30-minute intervals
    for ($hours = 0; $hours < $hoursLimit; $hours++) {
        for ($minutes = 0; $minutes < 60; $minutes += $interval) {
            $value = sprintf("%02d:%02d", $hours, $minutes);
            $label = sprintf("%02d:%02d", $hours, $minutes);
            $options .= "<option value=\"$value\">$label</option>\n";
        }
    }
    
    $value = sprintf("%02d:%02d", $hoursLimit, 0);
    $label = sprintf("%02d:%02d", $hoursLimit, 0);
    $options .= "<option value=\"$value\">$label</option>\n";
    
    return $options;
    }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận giá trị idCaLamHienTai từ form
    $idCaLamHienTai = isset($_POST['idCaLamHienTai']) ? intval($_POST['idCaLamHienTai']) : 1;
    $dateString = isset($_POST['ngay']) ? $conn->real_escape_string($_POST['ngay']) : $dateString;
    $idvitri = isset($_POST['idvitri']) ? intval($_POST['idvitri']) : 1;
    $idNguoiDung = isset($_POST['idNguoiDung']) ? intval($_POST['idNguoiDung']) : 1;
    $options = $_POST['options'];

    if($options == 1){//1 la ve som 2 la den muon
        $query = "SELECT dangkycalam.*, nguoidung.hoten, calam.thoigianketthuc 
              FROM dangkycalam 
              JOIN nguoidung ON nguoidung.id = dangkycalam.idnguoidung 
              JOIN calam ON calam.maca = dangkycalam.idcalam AND calam.idvitri = $idvitri
              WHERE dangkycalam.ngaydangky = '$dateString' 
              AND dangkycalam.idvitri = $idvitri 
              AND dangkycalam.idcalam = $idCaLamHienTai + 1 
              AND dangkycalam.idnguoidung != $idNguoiDung";
    }else{
        $query = "SELECT dangkycalam.*, nguoidung.hoten, calam.thoigianketthuc 
              FROM dangkycalam 
              JOIN nguoidung ON nguoidung.id = dangkycalam.idnguoidung 
              JOIN calam ON calam.maca = dangkycalam.idcalam AND calam.idvitri = $idvitri
              WHERE dangkycalam.ngaydangky = '$dateString' 
              AND dangkycalam.idvitri = $idvitri 
              AND dangkycalam.idcalam = $idCaLamHienTai - 1 
              AND dangkycalam.idnguoidung != $idNguoiDung";
    }

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_array($result);
        $id = htmlspecialchars($row['ID'], ENT_QUOTES, 'UTF-8');
            $hoten = htmlspecialchars($row['hoten'], ENT_QUOTES, 'UTF-8');
            
            echo "<input style='display:none' type='text' id='$id' name='catieptheo' value='$id'/>";
            echo "<b for='$id'>$hoten</b><br/><br/>";
            echo "<label for='time'>Thời gian xin phép</label>";
            echo "<select class='form-control' id='time' name='time'>";
            echo generateTimeOptions();
            echo "</select><br/>";
    }else{
        echo "<b style='color:red' for='$id'>Không có người hỗ trợ</b><br>";
    }
}
?>
