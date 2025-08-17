<?php session_start();
if(isset($_COOKIE['loggin']) == 1){

}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='login.php'</script>";
}
include 'connect.php';
$getAction = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM modangky"));
if($getAction['action'] == 0){
    echo "<script>alert('Hệ thống chưa mở đăng ký');</script>";
    echo "<script>window.location.href='index.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Space Coffee And Tea</title>
    <link rel="icon" href="img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/phache.css" rel="stylesheet">
    <style>
  .table-cell {
    position: relative;
  }
  .btnbottom {
    position: absolute;
    bottom: 0;
  }
</style>
</head>


<body id="page-top">
    
<?php
    include  'connect.php';
    require_once "components/convertName.php";
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $chinhSua = $_COOKIE['chinhSua'];
    $hoTen = $_COOKIE['hoTen'];
    $vaiTro = $_COOKIE['vaiTro'];
    
    $idvitri = 2;
    $ca = mysqli_query($conn,"SELECT * FROM calam WHERE idvitri = $idvitri");


    $currentDate = date('Y-m-d');

    $monday = date('Y-m-d', strtotime('monday this week', strtotime($currentDate)));
    $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($currentDate)));
    
    $nhanvien = mysqli_query($conn, "SELECT nguoidung.*, COUNT(dangkycalam.id) AS registration_count FROM nguoidung LEFT JOIN dangkycalam ON dangkycalam.idnguoidung = nguoidung.id AND dangkycalam.ngaydangky BETWEEN '$monday' AND '$sunday' WHERE nguoidung.vaitro = 1 GROUP BY nguoidung.id; ");

?>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include "./components/Sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include "./components/header.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    
                    <div class="col-md-12 col-sm-12">
                    <?php $check = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM khoadangky"));
                    if($vaiTro == 2){
                        if($check[0] == 0){
                            echo "<button class=\"btn btn-danger\" onclick=\"ChangeMode(1)\">Đang Đóng Đăng Ký</button><br><br>";
                        }else{
                            echo "<button class=\"btn btn-success\" onclick=\"ChangeMode(0)\">Đang Mở Đăng Ký</button><br><br>";
                        }
                    }
                    ?>   
                    
                    
                    <div class="table-responsive">
                    <?php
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
                        ?>

                        <table class="table bg-white table-bordered">
                            <thead>
                                
                                    <tr>
                                        <th colspan='8' class='text-center'>ĐĂNG KÝ PHUC VỤ</th>
                                    </tr>
                                    <tr>
                                        <th scope="col" >Ca làm</th>
                                        <?php foreach ($days as $index => $day): ?>
                                        <th scope="col"><?php echo $day; ?> (<?php echo $dates[$index]; ?>)</th>
                                        <?php endforeach; ?>
                                    </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($row = mysqli_fetch_array($ca)) {
                                    echo '<tr>';
                                    echo '<td><b>' . $row['tencalam'] . '</b></td>';
                                    $idCalam = $row['maca'];
                                    foreach ($dates as $date) {
                                        $nhanviendadangky = mysqli_query($conn, "SELECT nguoidung.hoten, dangkycalam.idnguoidung, dangkycalam.ID, nguoidung.color
                                        FROM nguoidung
                                        JOIN dangkycalam ON nguoidung.id = dangkycalam.idnguoidung 
                                        WHERE dangkycalam.ngaydangky = '$date' 
                                        AND dangkycalam.idcalam = '$idCalam' AND dangkycalam.idvitri = '$idvitri'");
                                        if (mysqli_num_rows($nhanviendadangky) > 0){
                                            echo '<td  class=\'table-cell\'>';
                                            while ($r = mysqli_fetch_array($nhanviendadangky)){
                                                

                                                // Use if-else instead of ternary operator to echo HTML content
                                                
                                                if ($chinhSua == 1){
                                                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>"  . convertName($r[0]) . " đăng ký</button>";
                                                    if($check[0] == 1){
                                                        echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}', '$idCalam')\"><i class='fa fa-right-left'></i></button><br>";
                                                    }else{
                                                        echo "<br/>";
                                                    }
                                               
                                                }else{
                                                    if ($r[1] == $idNguoiDung) {
                                                        
                                                        echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>"  . convertName($r[0]) . " đăng ký</button>";
                                                        if($check[0] == 1){
                                                            echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}', '$idCalam')\"><i class='fa fa-right-left'></i></button><br>";
                                                        }else{
                                                            echo "<br/>";
                                                        }
                                                    } else {
                                                        echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>"  . convertName($r[0]) . " đăng ký</button><br>";
                                                    }
    
                                                }
                                                
                                                // Conditional button rendering
                                                
                                                
                                            }   
                                            // Conditional button rendering
                                            if (mysqli_num_rows($nhanviendadangky) >= 150) {
                                                $button = "";
                                            } else {
                                                if ($check[0] == 1) {
                                                    $button = "<br><button class='btn btn-success' onclick='DangKyCaLam(\"$date\", $idvitri, $idNguoiDung, $idCalam)'>Đăng Ký</button><br>";
                                                } else {
                                                    $button = "<br/>";
                                                }
                                            }
                                            
                                        
                                        echo $button;
                                            echo '</td>';
                                        }else{
                                            echo '<td>';
                                            echo "<button class='btn btn-danger'>Trống</button><br/><br/>";
                                            echo "<button class='btn btn-success' onclick='DangKyCaLam(\"$date\", $idvitri, $idNguoiDung, $idCalam)'>Đăng Ký</button>";
                                            echo '</td>';
                                        }
                                    }
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
                            <tfood>
                                    <tr>
                                        <th scope="col" >Ca làm</th>
                                        <?php foreach ($days as $index => $day): ?>
                                        <th scope="col"><?php echo $day; ?> (<?php echo $dates[$index]; ?>)</th>
                                        <?php endforeach; ?>
                                    </tr>
                            </tfood>
                        </table>

                    </div>
                    


                    </div>

                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Space Coffee & Tea 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Đăng xuất</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Xác nhận đăng xuất.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Huỷ</button>
                    <a class="btn btn-primary" href="logout.php">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>
    <script>
    function openForm(ca, ngay, idca, idCalam) {
        document.getElementById("myForm").style.display = "block";
        document.getElementById("calam").textContent= ca + " | Ngày : " + ngay;
        document.getElementById("idca").value= idca;
        document.getElementById("idCalam").value= idCalam;
    }
    function closeForm() {
        document.getElementById("myForm").style.display = "none";
    }
    </script>

<script>
    function DangKyCaLam(ngay, idvitri, idnguoidung, idcalam) {
    // Data to be sent to the server
    var data = {
        ngay: ngay,
        idvitri: idvitri,
        idnguoidung: idnguoidung,
        idcalam: idcalam
    };

    // Perform AJAX request
    $.ajax({
        url: 'dangkycalam.php',
        type: 'POST',
        data: data,
        success: function(response) {
            try {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status == "success") {
                    alert('Đăng ký thành công!');
                    window.location.href = 'phucvunext';
                } else {
                    alert(jsonResponse.message);
                }
            } catch (e) {
                alert('Error parsing response: ' + e.message);
                console.log(response); // log the response for debugging
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert('AJAX request failed: ' + textStatus + ', ' + errorThrown);
        }
    });
}
function ChangeMode(mode) {
    // Data to be sent to the server
    var dataMode = {
        mode: mode
    };

    // Perform AJAX request
    $.ajax({
        url: 'changeMode.php',
        type: 'POST',
        data: dataMode,
        success: function(response) {
            try {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status == "success") {
                    alert('Đổi chế độ thành công!');
                    window.location.href = 'phucvunext';
                } else {
                    alert(jsonResponse.message);
                }
            } catch (e) {
                alert('Error parsing response: ' + e.message);
                console.log(response); // log the response for debugging
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert('AJAX request failed: ' + textStatus + ', ' + errorThrown);
        }
    });
}


    </script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <div class="form-popup" id="myForm">
    <form action="" method="post" class="form-container">
        <h3>Chuyển ca</h3>
        <p>Chọn nhân viên bạn muốn chuyển</p>
        <p id="calam"></p>
        <input type="text" name="idca" id="idca" style='display:none'>
        <input type="text" name="idCalam" id="idCalam" style='display:none'>
        <?php 
        $sql = mysqli_query($conn, "SELECT * FROM nguoidung WHERE id != $idNguoiDung");
        while ($row = mysqli_fetch_array($sql)){
        ?>
        <input type="radio" id= "<?php echo $row['id'] ?>" name="nhanvien" value="<?php echo $row['id']; ?>">
        <label for="<?php echo $row['id'] ?>"><?php echo $row['hoten']; ?></label><br>
        
        <?php
        }
        ?>
        <input type="radio" id= "" name="nhanvien" value="Huỷ">
        <label for="">Huỷ Đăng Ký</label><br>
        <button type="submit" name="chuyenCa" class="btn btn-success">Xác nhận</button>
        <button type="button" class="btn cancel" onclick="closeForm()">Đóng</button>
    </form>
    </div>
    <?php 
    require_once("components/tinhLuongTamThoi.php");
    if(isset($_POST['chuyenCa'])){
        if(isset($_POST['nhanvien'])){
            if($_POST['nhanvien'] == "Huỷ"){
                $idCa = $_POST['idca'];
                $getHoTen = mysqli_fetch_array(mysqli_query($conn, "SELECT nguoidung.hoten, calam.tencalam, dangkycalam.ngaydangky, vitri.tenvitri FROM nguoidung, dangkycalam, calam, vitri WHERE dangkycalam.ID = $idCa AND dangkycalam.idvitri = vitri.id AND dangkycalam.idnguoidung = nguoidung.id AND dangkycalam.idcalam = calam.maca LIMIT 1"));
                $history = "<b>{$hoTen}</b> đã huỷ <b>{$getHoTen[1]}</b> (<b>{$getHoTen[3]}</b>) ngày <b>{$getHoTen[2]}</b> của <b>{$getHoTen[0]}</b>";
                $sql = mysqli_query($conn, "DELETE FROM dangkycalam WHERE ID = $idCa");
                $sql_1 = mysqli_query($conn, "DELETE FROM luong WHERE iddangkycalam = $idCa");
                if($sql){
                    $log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
                    echo "<script>window.location.href='phucvunext'</script>";
                    exit();
                }
            }else{
                $newId = $_POST['nhanvien'];
                $idCa = $_POST['idca'];
                $idCalam = $_POST['idCalam'];

$getHoTen = mysqli_fetch_array(mysqli_query($conn, "SELECT nguoidung.hoten, calam.tencalam, dangkycalam.ngaydangky, vitri.tenvitri FROM nguoidung, dangkycalam, calam, vitri WHERE dangkycalam.ID = $idCa AND dangkycalam.idnguoidung = nguoidung.id AND vitri.id = dangkycalam.idvitri AND dangkycalam.idcalam = calam.maca LIMIT 1"));
                $getHoTenMoi = mysqli_fetch_array(mysqli_query($conn, "SELECT hoten FROM nguoidung WHERE nguoidung.id = $newId"));


                $sql = mysqli_query($conn, "UPDATE dangkycalam SET idnguoidung = $newId WHERE ID = $idCa");

                $tien = tinhLuongTamThoi($newId, $idCalam, $idvitri, $conn);
                $updateLuong = mysqli_query($conn, "UPDATE luong SET idnguoidung = '$newId', tien = '$tien' WHERE iddangkycalam = $idCa");
                
                if($sql && $updateLuong){
                    $history = "<b>{$hoTen}</b> đã chuyển ca của <b>{$getHoTen[0]}</b> ngày <b>{$getHoTen[2]}</b> ca <b>{$getHoTen[1]}</b> vị trí <b>{$getHoTen[3]}</b> sang cho <b>{$getHoTenMoi[0]}</b>";
                    $log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
                    echo "<script>window.location.href='phucvunext'</script>";
                    exit();
                }
            }
        }else{
            echo "<script>alert('Chọn nhân viên muốn chuyển ca');</script>";
            exit();
        }
    }
    
    ?>
</body>

</html>