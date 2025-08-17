<?php
ob_start();
    include 'connect.php';
    require_once 'components/tinhLuongTamThoi.php';
    $idCaDaDangKy = $_POST['idCaDaDangKy'];
    $idNguoiMoi = $_POST['idNguoiMoi'];
    
    $getDangKyCaLam = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM dangkycalam WHERE ID = $idCaDaDangKy"));
    $getNguoiMoi = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM nguoidung WHERE id = $idNguoiMoi"));
    $ngay = $getDangKyCaLam["ngaydangky"];
    $idvitri = $getDangKyCaLam['idvitri'];
    $idcalam = $getDangKyCaLam['idcalam'];

    if($idvitri == 1){
        $idvitriconlai = 2;
    }else{
        $idvitriconlai = 1;
    }
    $check = mysqli_query($conn, "SELECT * FROM dangkycalam WHERE idnguoidung = $idNguoiMoi AND ngaydangky = '$ngay' AND idcalam = $idcalam AND (idvitri = $idvitri OR idvitri = $idvitriconlai)");

    if(mysqli_num_rows($check) > 0){
        ob_end_clean();
        echo json_encode(["status" => "error", "message" => "Nhân viên đã đăng ký ca này rồi"]);
    }else{
        $sql = mysqli_query($conn, "UPDATE dangkycalam SET idnguoidung = $idNguoiMoi WHERE ID = $idCaDaDangKy");
        $luongTamThoi = tinhLuongTamThoi($idNguoiMoi, $idcalam, $idvitri, $conn);
        $sql_1 = mysqli_query($conn, "UPDATE luong SET idnguoidung = $idNguoiMoi, tien = $luongTamThoi WHERE iddangkycalam = $idCaDaDangKy");
        if($sql && $sql_1){
            ob_end_clean();
            echo json_encode(["status" => "success", "message" => "Thành công"]);
        }else{
            ob_end_clean();
            echo json_encode(["status" => "error", "message" => "Thất bại"]);
        }
    }
    
?>