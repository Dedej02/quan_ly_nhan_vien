<?php session_start();
if(isset($_COOKIE['loggin']) == 1){

}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='login.php'</script>";
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta property="og:url"                content="https://spacecoffee.io.vn/" />
    <meta property="og:title"              content="Space Coffee & Tea" />
    <meta property="og:image"              content="components/images/logo.jpg" />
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
    

    </style>
</head>


<body id="page-top">
    
<?php
    include  'connect.php';
    require_once "components/convertName.php";
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $hoTen = $_COOKIE['hoTen'];
    $idvitri = 2;
    $ca = mysqli_query($conn,"SELECT * FROM calam WHERE idvitri = $idvitri");

    $dateNow = new DateTime();
    $currentDate = $dateNow->format('Y-m-d');
    $hourString = $dateNow->format('H:i:s');

    $monday = date('Y-m-d', strtotime('monday this week', strtotime($currentDate)));
    $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($currentDate)));
    
    $nhanvien = mysqli_query($conn, "SELECT nguoidung.*, COUNT(dangkycalam.id) AS registration_count FROM nguoidung LEFT JOIN dangkycalam ON dangkycalam.idnguoidung = nguoidung.id AND dangkycalam.ngaydangky BETWEEN '$monday' AND '$sunday' WHERE nguoidung.vaitro = 1 GROUP BY nguoidung.id; ");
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

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <!-- <h1 class="h3 mb-0 text-gray-800">Đăng ký pha chế</h1> -->
                        <?php
                        
                        if($_COOKIE['vaiTro'] == 2){
                            echo "<button class='btn btn-success'><a class='text-white' style='text-decoration:none' href='admin/phucvu.php'>Điều Chỉnh</a></button>";
                        }

                        ?>
                    </div>
                    
                    <br><br>
                    <div class="col-lg-12">
                        <div class="table-responsive ">
                            <?php
                        $weekNumber = date("W") - 1;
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

                            <table class="table table-bordered bg-white" >
                                <thead class='bg-white'>
                                    <tr>
                                        <th colspan='8' class='text-center'>PHA CHẾ</th>
                                    </tr>
                                    <tr>
                                        <th scope="col">Ca làm</th>
                                        <?php foreach ($days as $index => $day): ?>
                                        <th scope="col"><?php echo $day; ?></th>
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
                                        $nhanviendadangky = mysqli_query($conn, "SELECT 
                                                                                    nguoidung.hoten, 
                                                                                    dangkycalam.idnguoidung, 
                                                                                    dangkycalam.ID, 
                                                                                    nguoidung.color, 
                                                                                    dangkycalam.idcalam, 
                                                                                    calam.thoigianbatdau,
                                                                                    calam.thoigianketthuc,
                                                                                    dangkycalam.tachca
                                                                                FROM 
                                                                                    dangkycalam
                                                                                JOIN 
                                                                                    nguoidung ON nguoidung.id = dangkycalam.idnguoidung 
                                                                                JOIN 
                                                                                    calam ON calam.maca = dangkycalam.idcalam
                                                                                WHERE 
                                                                                    dangkycalam.ngaydangky = '$date' 
                                                                                    AND dangkycalam.idcalam = '$idCalam' 
                                                                                    AND dangkycalam.idvitri = '$idvitri'
                                                                                    AND calam.idvitri = $idvitri;
                                                                                ");
                                        if (mysqli_num_rows($nhanviendadangky) > 0){
                                            $currentDate = date('Y-m-d');
                                            echo '<td>';
                                            while ($r = mysqli_fetch_array($nhanviendadangky)){
                                                
                                                if ($r[1] == $idNguoiDung) {
                                                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'> " . convertName($r[0]) . "</button>";
                                                    if($currentDate == $date){
                                                        if($r[5] > $hourString){
                                                            echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}')\"><i class='fa fa-right-left'></i></button>";
                                                        }
                                                    }elseif($currentDate < $date){
                                                        echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}')\"><i class='fa fa-right-left'></i></button>";
                                                    }
                                                    echo "<br/>";
                                                } else {
                                                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>" . convertName($r[0]) . "</button><br/>";
                                                    echo "<br/>";
                                                }
                                                
                                                if($r[1] == $idNguoiDung){
                                                    if(mysqli_num_rows($nhanviendadangky) < 2){
                                                        if($r[7] == 0){
                                                            if($currentDate == $date){
                                                                if($hourString < $r[6]){
                                                                    echo "<br/><button class='btn btn-danger' onclick='TachCa({$r[1]}, {$r[2]})'>Tách Ca</button><br/>";
                                                                }
                                                            }elseif($currentDate < $date){
                                                                echo "<br/><button class='btn btn-danger' onclick='TachCa({$r[1]}, {$r[2]})'>Tách Ca</button><br/>";
                                                            }
                                                        }
                                                    }
                                                    
                                                    if(strtotime($date) == strtotime($currentDate)){
                                                        $veSomButton = "<button class='btn btn-secondary' onclick=\"VeSom('{$r[4]}','{$r[2]}', '$date')\">Về Sớm</button><br/><br/>";
                                                        $denMuonButton = "<button class='btn btn-secondary' onclick=\"DenMuon('{$r[4]}','{$r[2]}', '$date')\">Đi Muộn</button><br/>";

                                                        if (strtotime($hourString) < strtotime($r[6])) {
                                                            echo "<br/>";
                                                            echo $veSomButton;
                                                            
                                                            if (strtotime($hourString) < strtotime($r[5])) {
                                                                echo $denMuonButton;
                                                            }
                                                        } elseif (strtotime($hourString) < strtotime($r[5])) {
                                                            echo "<br/>";
                                                            echo $denMuonButton;
                                                        }

                                                    }elseif(strtotime($date) > strtotime($currentDate)){
                                                            echo "<br/>";
                                                            echo "<button class='btn btn-secondary' onclick=\"VeSom('{$r[4]}','{$r[2]}', '$date')\">Về Sớm</button><br/><br/>";
                                                            echo "<button class='btn btn-secondary' onclick=\"DenMuon('{$r[4]}','{$r[2]}', '$date')\">Đi Muộn</button><br/>";
                                                    }
                                                }else{
                                                    if(mysqli_num_rows($nhanviendadangky) < 2)
                                                    {
                                                        if($r[7] == 1){
                                                            echo "<button class='btn btn-success' onclick='DangKyCaMoi($idNguoiDung, \"$date\", $idvitri, $r[4])'>Đăng Ký</button>";
                                                        }
                                                    }
                                                }
                                                
                                            }  
                                            echo '</td>';
                                        }else{
                                            echo '<td>';
                                            echo "<button class='btn btn-danger'>Trống</button><br/><br/>";
                                            echo '</td>';
                                        }
                                    }
                                    echo '</tr>';
                                }
                                ?>
                                </tbody>
                                <tfood class='bg-white'>
                                    <tr>
                                        <th scope="col">Ca làm</th>
                                        <?php foreach ($days as $index => $day): ?>
                                        <th scope="col"><?php echo $day; ?></th>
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
    function openForm(ca, ngay, idca) {
        document.getElementById("myForm").style.display = "block";
        document.getElementById("calam").textContent = ca + " | Ngày : " + ngay;
        document.getElementById("idca").value = idca;
    }

    function closeForm() {
        document.getElementById("myForm").style.display = "none";
        document.getElementById("XinPhep").style.display = "none";
    }
    </script>
    <script>
    function VeSom(idCaLamHienTai, idDangKyCaLamHienTai, ngay) {
        document.getElementById("XinPhep").style.display = "block";
        document.getElementById("iddangkylamhientai").value = idDangKyCaLamHienTai;
        document.getElementById("optionxinphep").value = "vesom";
        document.getElementById("noidung").textContent = 'XIN PHÉP VỀ SỚM';
        var formData = {
            ngay: ngay,
            idvitri:  <?php echo $idvitri; ?>,
            idCaLamHienTai: idCaLamHienTai,
            idNguoiDung : <?php echo $idNguoiDung; ?>,
            options : 1
        };
        $.ajax({
            type: 'POST',
            url: 'formChuyenCaXinPhep.php', // URL to handle the request
            data: formData,
            success: function(response) {
                $('#result').html(response);
            },
            error: function() {
                alert('An error occurred. Please try again.');
            }
        });
    }
    function DenMuon(idCaLamHienTai, idDangKyCaLamHienTai, ngay) {
        document.getElementById("XinPhep").style.display = "block";
        document.getElementById("iddangkylamhientai").value = idDangKyCaLamHienTai;
        document.getElementById("optionxinphep").value = "denmuon";
        document.getElementById("noidung").textContent = 'XIN PHÉP ĐẾN MUỘN';
        var formData = {
            ngay: ngay,
            idvitri:  <?php echo $idvitri; ?>,
            idCaLamHienTai: idCaLamHienTai,
            idNguoiDung : <?php echo $idNguoiDung; ?>,
            options : 2
        };
        $.ajax({
            type: 'POST',
            url: 'formChuyenCaXinPhep.php', // URL to handle the request
            data: formData,
            success: function(response) {
                $('#result').html(response);
            },
            error: function() {
                alert('An error occurred. Please try again.');
            }
        });
    }

    function closeForm() {
        document.getElementById("XinPhep").style.display = "none";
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
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status === "success") {
                    alert('Đăng ký thành công!');
                    window.location.href = 'phucvu';
                } else {
                    alert(jsonResponse.message);
                }
            },

        });
    }
    </script>
     <script>
    function TachCa(idNguoiDung, idCa) {
        if (confirm("Xác nhận tách ca") == true) {
            let now = new Date();

let hours = now.getHours();   // Current hour (0-23)
let minutes = now.getMinutes(); // Current minute (0-59)
let seconds = now.getSeconds(); // Current second (0-59)

var data = {
    idNguoiDung: idNguoiDung,
    idCa: idCa,
    timeNow: `${hours}:${minutes}:${seconds}`
};
// Perform AJAX request
$.ajax({
    url: 'tachca.php',
    type: 'POST',
    data: data,
    success: function(response) {
        var jsonResponse = JSON.parse(response);
        if (jsonResponse.status === "success") {
            alert('Tách thành công!');
            window.location.href = 'phucvu';
        } else {
            alert(jsonResponse.message);
        }
    },

});
        } else {
        
        }

    }
    </script>
     <script>
    function DangKyCaMoi(idNguoiDung, ngay, idvitri, idcalam) {
        let now = new Date();

        let hours = now.getHours();   // Current hour (0-23)
        let minutes = now.getMinutes(); // Current minute (0-59)
        let seconds = now.getSeconds(); // Current second (0-59)

        var data = {
            idNguoiDung: idNguoiDung,
            ngay: ngay,
            idvitri : idvitri,
            idcalam : idcalam,
            timeNow : `${hours}:${minutes}:${seconds}`
        };
        // Perform AJAX request
        $.ajax({
            url: 'dangkycamoi.php',
            type: 'POST',
            data: data,
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status === "success") {
                    alert('Tách thành công!');
                    window.location.href = 'phucvu';
                } else {
                    alert(jsonResponse.message);
                }
            },

        });
    }
    </script>
<script>
function ChuyenCa() {
    const selectedRadio = document.querySelector('input[name="nhanvien"]:checked');
    const idNguoiMoi = selectedRadio ? selectedRadio.value : null;
    const idCaDaDangKy = document.getElementById('idca').value;

    var datas = {
        idCaDaDangKy: idCaDaDangKy,
        idNguoiMoi: idNguoiMoi
    };

    $.ajax({
        url: 'chuyenca.php',
        type: 'POST',
        data: datas,
        success: function(response) {
            try {
                var jsonResponse = JSON.parse(response);  // Parse the response only once
                
                if (jsonResponse.status === "success") {
                    alert('Chuyển thành công!');
                    window.location.href = 'phucvu.php';
                } else {
                    alert(jsonResponse.message);
                }
            } catch (e) {
                console.error("Failed to parse JSON response:", e);
                alert("Có lỗi xảy ra, vui lòng thử lại.");
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("AJAX error:", textStatus, errorThrown);
            alert("Có lỗi xảy ra khi gửi yêu cầu, vui lòng thử lại.");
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
    <div class="form-popup-bosung" id="XinPhep">
        <form action="" method="post" class="form-container">
            <h3 id='noidung'></h3>

            <input type="text" id='optionxinphep' name='optionxinphep' value='' style='display : none'>
            <p>Ca thay thế</p>
            <div id="result">
            </div>
            <input type="text" style='display: none;' value="" id='iddangkylamhientai' name='iddangkylamhientai'>
            
            <br/>
            <button type="submit" name="xinPhep" class="btn btn-success">Xác nhận</button>
            <button type="button" class="btn cancel" onclick="closeForm()">Đóng</button>
        </form>
    </div>

    <div class="form-popup" id="myForm">
        <div class="form-container">
            <h3>Chuyển ca</h3>
            <p>Chọn nhân viên bạn muốn chuyển</p>
            <p id="calam"></p>
            <input type="text" name="idca" id="idca" style='display:none'>
            <?php 
        $sql = mysqli_query($conn, "SELECT * FROM nguoidung WHERE id != $idNguoiDung");
        while ($row = mysqli_fetch_array($sql)){
        ?>
            <input type="radio" id="<?php echo $row['id'] ?>" name="nhanvien" value="<?php echo $row['id']; ?>">
            <label for="<?php echo $row['id'] ?>"><?php echo $row['hoten']; ?></label><br>
            <?php
        }
        ?>
            <button class="btn btn-success" onclick="ChuyenCa()">Xác nhận</button>
            <button type="button" class="btn cancel" onclick="closeForm()">Đóng</button>
        </div>
    </div>
    <?php 
    
    if(isset($_POST['chuyenCa'])){
        if(isset($_POST['nhanvien'])){
            $newId = $_POST['nhanvien'];
            $idCa = $_POST['idca'];
            $sql = mysqli_query($conn, "UPDATE dangkycalam SET idnguoidung = $newId WHERE ID = $idCa");
            if($sql){
                echo "<script>window.location.href='phucvu'</script>";
            }
        }else{
            echo "<script>alert('Chọn nhân viên muốn chuyển ca');</script>";
        }
    }

    if(isset($_POST['xinPhep'])){
        if(isset($_POST['catieptheo'])){
            if(isset($_POST['time']) != 1 || $_POST['time'] == '00:00'){
                echo "<script>alert('Vui lòng chọn thời gian và option xin phép');</script>";
                exit();
            }else{
                $time = $_POST['time'];
                $idNguoiDungTruoc = $idNguoiDung;
                $hoTenNguoiApply = $hoTen;
                $idDangKyCaLamHienTai = $_POST['iddangkylamhientai'];
                $idDangKyCaLamTiepTheo = $_POST['catieptheo'];
                $getUserSau = mysqli_fetch_array(mysqli_query($conn, "SELECT nguoidung.* FROM nguoidung, dangkycalam WHERE nguoidung.id = dangkycalam.idnguoidung AND dangkycalam.ID = $idDangKyCaLamTiepTheo"));
                $idNguoiDungSau = $getUserSau['id'];
                $hoTenNguoiDuocChon = $getUserSau['hoten'];

                if($_POST['optionxinphep'] == 'vesom'){
                    $ghiChu = "NV {$hoTenNguoiApply} xin phép được về sớm và NV {$hoTenNguoiDuocChon} sẽ thay thế ";
                    $option = 'vesom';
                }else{
                    $ghiChu = "NV {$hoTenNguoiApply} xin phép được đến muộn và NV {$hoTenNguoiDuocChon} sẽ hỗ trợ";
                    $option = 'denmuon';
                }
                $sql = mysqli_query($conn, "INSERT INTO vesom (idnguoidungtruoc, idnguoidungsau, iddangkycalamhientai, iddangkycalamtieptheo, noidung, options, thoigian) VALUES($idNguoiDungTruoc, $idNguoiDungSau, $idDangKyCaLamHienTai, $idDangKyCaLamTiepTheo, '$ghiChu', '$option', '$time')");
                if($sql){
                    $history = "<b>{$hoTen}</b> đã gửi đơn xin phép";
                    $log = mysqli_query($conn, "INSERT INTO loghistory (history, time) VALUES ('$history', now())");
                    echo "<script>alert('Thành công. Vui lòng đợi Admin duyệt. Ca đầu sẽ tự động CHECK-OUT và CHECK-IN cho ca sau');</script>";
                    exit();
                }else{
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