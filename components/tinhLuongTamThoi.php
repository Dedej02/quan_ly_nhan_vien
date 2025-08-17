<?php
function tinhLuongTamThoi($idnguoidung, $idcalam, $idvitri, $conn)
{
                    $hour = 6;
                    $mucluong = 0;
                    if($idcalam == 4){
                        $hour = 4;
                    }elseif($idcalam == 3){
                        $hour = 5;
                    }elseif($idcalam == 1 || $idcalam == 2){
                        $hour = 6;
                    }
                    // 1 la pha che, 2 la phuc vu
                    echo $idnguoidung;
                    if($idvitri == 1){
                        $getMucLuong = mysqli_query($conn, "SELECT luongphache FROM nguoidung WHERE id = $idnguoidung");
                        $resultMucLuong = mysqli_fetch_array($getMucLuong);
                        $mucluong = $resultMucLuong[0];
                    }elseif($idvitri == 2){
                        $getMucLuong = mysqli_query($conn, "SELECT luongphucvu FROM nguoidung WHERE id = $idnguoidung");
                        $resultMucLuong = mysqli_fetch_array($getMucLuong);
                        $mucluong = $resultMucLuong[0];
                    }  
                    $tien = $mucluong * $hour;
                    return $tien;
}

?>