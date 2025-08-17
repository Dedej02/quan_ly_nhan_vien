<?php
session_start();
include 'connect.php';
$idNguoiDung = $_COOKIE['idNguoiDung'];
    $idvitri = 2;
    $ca = mysqli_query($conn,"SELECT * FROM calam WHERE idvitri = $idvitri");


    $currentDate = date('Y-m-d');

    $monday = date('Y-m-d', strtotime('monday this week', strtotime($currentDate)));
    $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($currentDate)));
    
    $nhanvien = mysqli_query($conn, "SELECT nguoidung.*, COUNT(dangkycalam.id) AS registration_count FROM nguoidung LEFT JOIN dangkycalam ON dangkycalam.idnguoidung = nguoidung.id AND dangkycalam.ngaydangky BETWEEN '$monday' AND '$sunday' WHERE nguoidung.vaitro = 1 GROUP BY nguoidung.id; ");

$weekNumber = date("W");
$startOfYear = new DateTime("first day of January this year");

$startOfWeek = clone $startOfYear;
$startOfWeek->modify("+$weekNumber week");
$startOfWeek->modify('monday this week'); 

$days = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ Nhật'];
$dates = []; 

foreach ($days as $index => $day) {
    $currentDate = clone $startOfWeek;
    $currentDate->modify("+$index day");
    $dates[] = $currentDate->format('Y-m-d');
}

echo '<table class="table text-center">
        <thead>
            <tr>
                <th scope="col">Ca làm</th>';

foreach ($days as $index => $day) {
    echo '<th scope="col">' . $day . ' (' . $dates[$index] . ')</th>';
}

echo '</tr>
    </thead>
    <tbody>';

while ($row = mysqli_fetch_array($ca)) {
    echo '<tr style="height: 200px">
            <td><b>' . $row['tencalam'] . '</b></td>';
    $idCalam = $row['maca'];
    foreach ($dates as $date) {
        $nhanviendadangky = mysqli_query($conn, "SELECT nguoidung.hoten, dangkycalam.idnguoidung, dangkycalam.ID, nguoidung.color
        FROM nguoidung
        JOIN dangkycalam ON nguoidung.id = dangkycalam.idnguoidung 
        WHERE dangkycalam.ngaydangky = '$date' 
        AND dangkycalam.idcalam = '$idCalam' AND dangkycalam.idvitri = '$idvitri'");
        if (mysqli_num_rows($nhanviendadangky) > 0){
            echo '<td>';
            while ($r = mysqli_fetch_array($nhanviendadangky)){
                if ($r[1] == $idNguoiDung) {
                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>{$r[0]} đã đăng ký</button>";
                    echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}', '$idCalam')\"><i class='fa fa-right-left'></i></button><br/>";
                    echo "<br/>";
                } else {
                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>{$r[0]} đã đăng ký</button><br/>";
                    echo "<br/>";
                }
                
                $button = (mysqli_num_rows($nhanviendadangky) >= $row['soluong']) 
                    ? "" 
                    : "<button class='btn btn-success' onclick='DangKyCaLam(\"$date\", $idvitri, $idNguoiDung, $idCalam)'>Đăng Ký</button>";
                
                echo $button;
            }  
            echo '</td>';
        } else {
            echo '<td>';
            echo "<button class='btn btn-danger'>Trống</button><br/><br/>";
            echo "<button class='btn btn-success' onclick='DangKyCaLam(\"$date\", $idvitri, $idNguoiDung, $idCalam)'>Đăng Ký</button>";
            echo '</td>';
        }
    }
    echo '</tr>';
}

echo '</tbody></table>';
?>
