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
</head>


<body id="page-top">
    
<?php
    include  'connect.php';
    
    $idNguoiDung = $_COOKIE['idNguoiDung'];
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

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <!-- <h1 class="h3 mb-0 text-gray-800">Lich cá nhân</h1> -->
                    </div>
                    
                    <br><br>
                    <div class="col-lg-12">
                    <div class="table-responsive">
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

                        <table class="table bg-white table-bordered">
                            <thead>
                            <tr>
                                        <th colspan='8' class='text-center'>LỊCH CÁ NHÂN</th>
                                    </tr>
                                <tr>
                                    <th scope="col">Ca làm</th>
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
                                        $nhanviendadangky = mysqli_query($conn, "SELECT 
                                                nguoidung.hoten, 
                                                dangkycalam.idnguoidung, 
                                                dangkycalam.ID, 
                                                nguoidung.color, 
                                                vitri.tenvitri
                                            FROM 
                                                dangkycalam
                                            INNER JOIN 
                                                nguoidung ON nguoidung.id = dangkycalam.idnguoidung
                                            INNER JOIN 
                                                vitri ON vitri.id = dangkycalam.idvitri
                                            WHERE 
                                                dangkycalam.ngaydangky = '$date' 
                                                AND dangkycalam.idcalam = '$idCalam' 
                                                AND dangkycalam.idnguoidung = $idNguoiDung;
                                            ");
                                        if (mysqli_num_rows($nhanviendadangky) > 0){
                                            echo '<td>';
                                            while ($r = mysqli_fetch_array($nhanviendadangky)){
                                                
                                                    echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>{$r[4]}</button>";
                                                    echo "<br/>";
                                                    // echo "<button class='btn' onclick=\"openForm('{$row['tencalam']}', '$date', '{$r[2]}')\"><i class='fa fa-right-left'></i></button><br/>";
                                                    echo "<br/>";

                                                    $now = new DateTime();
                                                    $dateString = $now->format('Y-m-d');
                                                    $hourString = $now->format('H:i:s');

                                                    // Checkin logic
                                                    $checkinQuery = "SELECT calam.thoigianbatdau FROM calam, dangkycalam 
                                                                    WHERE calam.maca = dangkycalam.idcalam 
                                                                    AND dangkycalam.idnguoidung = $idNguoiDung 
                                                                    AND dangkycalam.ID = '{$r[2]}'  
                                                                    AND dangkycalam.ngaydangky = '$dateString' LIMIT 1;";
                                                    $checkinResult = mysqli_query($conn, $checkinQuery);

                                                    if (mysqli_num_rows($checkinResult) > 0) {
                                                        $resultTime = mysqli_fetch_array($checkinResult);
                                                        $resultCheck = new DateTime($resultTime[0]);
                                                        $resultCheck->setDate($now->format('Y'), $now->format('m'), $now->format('d'));

                                                        $nowPlus = clone $now;
                                                        $nowPlus->add(new DateInterval('PT30M'));

                                                        $nowMinus = clone $now;
                                                        $nowMinus->sub(new DateInterval('PT30M'));

                                                        $ciQuery = "SELECT checkin FROM luong WHERE iddangkycalam = {$r[2]}";
                                                        $ciResult = mysqli_fetch_array(mysqli_query($conn, $ciQuery));

                                                        if ($resultCheck >= $nowMinus && $resultCheck <= $nowPlus) {
                                                            if ($ciResult[0] == '00:00:00') {
                                                                echo "<button class='btn btn-success' onclick='CheckIn(\"$hourString\", {$r[2]}, \"{$resultTime[0]}\")'>CHECK IN</button><br/><br/>";
                                                            } else {
                                                                
                                                            }
                                                        } else {
                                                           
                                                        }
                                                    }

                                                    // Checkout logic
                                                    $checkoutQuery = "SELECT calam.thoigianketthuc FROM calam, dangkycalam 
                                                                    WHERE calam.maca = dangkycalam.idcalam 
                                                                    AND dangkycalam.idnguoidung = $idNguoiDung 
                                                                    AND dangkycalam.ID = {$r[2]} 
                                                                    AND dangkycalam.ngaydangky = '$dateString' LIMIT 1;";
                                                    $checkoutResult = mysqli_query($conn, $checkoutQuery);

                                                    if (mysqli_num_rows($checkoutResult) > 0) {
                                                        $resultTimeOut = mysqli_fetch_array($checkoutResult);
                                                        $timeNow = new DateTime($hourString);
                                                        $timeAllowCheckOut = new DateTime($resultTimeOut[0]);
                                                        $interval = $timeNow->diff($timeAllowCheckOut);

                                                        $coQuery = "SELECT checkout FROM luong WHERE iddangkycalam = {$r[2]}";
                                                        $coResult = mysqli_fetch_array(mysqli_query($conn, $coQuery));

                                                        $ciQuery = "SELECT checkin FROM luong WHERE iddangkycalam = {$r[2]}";
                                                        $ciResult = mysqli_fetch_array(mysqli_query($conn, $ciQuery));

                                                        if($ciResult[0] != '00:00:00'){
                                                            if ($coResult[0] == '00:00:00') {
                                                                echo "<button class='btn btn-success' onclick='CheckOut(\"$hourString\", {$r[2]})'>CHECK OUT</button><br/><br/>";
                                                            } else {
                                                                
                                                            }
                                                        }else{
                                                            
                                                        }
                                                    }

                                                    $query = "
                                                        SELECT checkin, checkout 
                                                        FROM luong 
                                                        WHERE iddangkycalam = ?
                                                    ";

                                                    // Prepare and execute the statement
                                                    $stmt = $conn->prepare($query);
                                                    $stmt->bind_param('i', $r[2]);
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();
                                                    $data = $result->fetch_assoc();

                                                    // Check and display check-in status
                                                    if ($data['checkin'] != '00:00:00') {
                                                        echo "<button class='btn btn-warning'>ĐÃ CHECK IN</button><br/><br/>";
                                                    }

                                                    // Check and display check-out status
                                                    if ($data['checkout'] != '00:00:00') {
                                                        echo "<button class='btn btn-warning'>ĐÃ CHECK OUT</button><br/><br/>";
                                                    }
                                                    
                                                    
                                                    // Close the statement
                                                    $stmt->close();

                                                    

                                            }  
                                            echo '</td>';

                                        }else{
                                            echo '<td>';
                                            echo "<button class='btn'>Trống</button><br/><br/>";
                                            
                                            echo '</td>';
                                        }
                                    }
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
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
        document.getElementById("calam").textContent= ca + " | Ngày : " + ngay;
        document.getElementById("idca").value= idca;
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
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Đăng ký thành công!');
                window.location.href = 'lichcanhan.php';
            } else {
                alert(jsonResponse.message);
            }
        },
        
        });
    }
    </script>
    <script>
        function CheckIn(timeCheck, iddangkycalam, timeOK) {
        // Data to be sent to the server
        var data = {
            timeCheck: timeCheck,
            iddangkycalam: iddangkycalam,
            timeOK : timeOK
        };
        // Perform AJAX request
        $.ajax({
            url: 'checkin.php',
            type: 'POST',
            data: data,
            success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Check-in thành công!');
                window.location.href = 'lichcanhan.php';
            } else {
                alert(jsonResponse.message);
            }
        },
        
        });
        
    }
    function CheckOut(timeCheck, iddangkycalam) {
        // Data to be sent to the server
        var data = {
            timeCheck: timeCheck,
            iddangkycalam: iddangkycalam
        };
        // Perform AJAX request
        $.ajax({
            url: 'checkout.php',
            type: 'POST',
            data: data,
            success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Check-Out thành công!');
                window.location.href = 'lichcanhan.php';
            } else {
                alert(jsonResponse.message);
            }
        },
        
        });}
    </script>
    

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

    <div class="form-popup" id="myForm">
    <form action="" method="post" class="form-container">
        <h3>Chuyển ca</h3>
        <p>Chọn nhân viên bạn muốn chuyển</p>
        <p id="calam"></p>
        <input type="text" name="idca" id="idca" style='display:none'>
        <?php 
        $sql = mysqli_query($conn, "SELECT * FROM nguoidung WHERE id != $idNguoiDung");
        while ($row = mysqli_fetch_array($sql)){
        ?>
        <input type="radio" id= "<?php echo $row['id'] ?>" name="nhanvien" value="<?php echo $row['id']; ?>">
        <label for="<?php echo $row['id'] ?>"><?php echo $row['hoten']; ?></label><br>
        <?php
        }
        ?>
        <button type="submit" name="chuyenCa" class="btn btn-success">Xác nhận</button>
        <button type="button" class="btn cancel" onclick="closeForm()">Đóng</button>
    </form>
    </div>
    <?php 
    
    if(isset($_POST['chuyenCa'])){
        if(isset($_POST['nhanvien'])){
            $newId = $_POST['nhanvien'];
            $idCa = $_POST['idca'];
            $sql = mysqli_query($conn, "UPDATE dangkycalam SET idnguoidung = $newId WHERE ID = $idCa");
            if($sql){
                echo "<script>window.location.href='lichcanhan.php'</script>";
            }
        }else{
            echo "<script>alert('Chọn nhân viên muốn chuyển ca');</script>";
        }
    }
    
    ?>
</body>

</html>