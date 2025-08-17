<?php session_start();
if(isset($_COOKIE['loggin']) == 1){
    if($_COOKIE['vaiTro'] == 1){
        echo "<script>alert('Vui lòng đăng nhập trước');</script>";
        echo "<script>window.location.href='../logout.php'</script>";
    }
}else{
    echo "<script>alert('Vui lòng đăng nhập trước');</script>";
    echo "<script>window.location.href='../login.php'</script>";
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
$months = [
    1 => 'Tháng 1',
    2 => 'Tháng 2',
    3 => 'Tháng 3',
    4 => 'Tháng 4',
    5 => 'Tháng 5',
    6 => 'Tháng 6',
    7 => 'Tháng 7',
    8 => 'Tháng 8',
    9 => 'Tháng 9',
    10 => 'Tháng 10',
    11 => 'Tháng 11',
    12 => 'Tháng 12'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <meta property="og:url"                content="https://spacecoffee.io.vn/" />
    <meta property="og:title"              content="Space Coffee & Tea" />
    <meta property="og:image"              content="components/images/logo.jpg" />

    <title>Space Coffee And Tea</title>
    <link rel="icon" href="../img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/phache.css" rel="stylesheet">
    <link href="components/table.css" rel="stylesheet">
</head>


<body id="page-top">
    <?php
    include '../connect.php';

    // Retrieve user information from cookies
    $idNguoiDung = $_GET['id'];

    $getHoTen = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM nguoidung WHERE id = $idNguoiDung"));

    $hoTen = $getHoTen['hoten'];

    // Define the current year and month
    $year = 2024;
    if(isset($_GET['month'])){
        $month = $_GET['month'];
    }else{
        $month = date('m');
    }
    // Initialize DateTime objects for the first and last dates of the month
    $firstDate = new DateTime("$year-$month-01");
    $first = $firstDate->format('Y-m-d');

    $lastDate = clone $firstDate; // Clone the firstDate to avoid modifying it
    $lastDate->modify('last day of this month');
    $last = $lastDate->format('Y-m-d');
    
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
                        <h1 class="h3 mb-0 text-gray-800">Thống kê cá nhân</h1>
                    </div>
                    <div class="col-lg-3 col-xs-3 col-md-3">
                            <select name="month" id="month-select" class="form-control">
                                <?php foreach ($months as $key => $m): ?>
                                    <option value="<?= sprintf('%02d', $key) ?>" <?= $key == $month ? 'selected' : '' ?>>
                                        <?= $m ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br>
                        </div>

                    <p class="mb-0 text-gray-800">Tháng <?php echo $month; ?> - NV : <?php echo $hoTen; ?></p>
                    
                    <a class='btn btn-success' href="tablethongkecanhan.php?id=<?php echo $idNguoiDung; ?>&month=<?php echo $month ?>">Xuất File Pdf</a>
                    <div class="col-lg-12">
                   
                    <div class="table-responsive">
                   
                        <table class="table text-center">
                            <thead class='bg-success table-bordered text-white' >
                                <tr>
                                    <th scope="col">STT</th>  
                                    <th scope="col">Ca</th>  
                                    <th scope="col">Vị trí</th>
                                    <th scope="col">Mức lương</th>
                                    <th scope="col">Số giờ làm</th>
                                    <th scope="col">Ngày</th>
                                    <th scope="col">Tiền tạm tính</th>
                                    <th scope="col">Tiền phạt</th>
                                    <th scope="col">Ghi chú</th>
                                    <th scope="col">Tổng thực nhận</th>
                                    <th scope="col">Ứng lương</th>
                                </tr>
                            </thead>
                            <tbody class='table-bordered'>
                                <?php
                                    $tongtien = 0;
                                    $tamtinh = 0;
                                    $tongphat = 0;
                                    $ungluong = 0;
                                    $sql = mysqli_query($conn, "SELECT
    calam.tencalam,
    vitri.id,
    vitri.tenvitri,
    dangkycalam.idcalam,
    dangkycalam.ngaydangky,
    luong.tien,
    luong.phat,
    luong.ghichu,
    luong.dahoanthanh,
    luong.checkin,
    luong.checkout,
    dangkycalam.ID
FROM 
    dangkycalam
JOIN 
    luong ON dangkycalam.ID = luong.iddangkycalam
JOIN 
    calam ON calam.maca = dangkycalam.idcalam
JOIN 
    vitri ON dangkycalam.idvitri = vitri.id
WHERE 
    dangkycalam.idnguoidung = $idNguoiDung
    AND dangkycalam.ngaydangky BETWEEN '$first' AND '$last'
    AND calam.idvitri = dangkycalam.idvitri
ORDER BY 
    dangkycalam.ngaydangky ASC;

                                    ");
                                    $i = 0;
                                    $rows = [];
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $rows[$row['ngaydangky']][] = $row;
                                    }

                                    foreach ($rows as $ngaydangky => $dayRows) {
                                        $rowspan = count($dayRows);
                                        foreach ($dayRows as $index => $row) {
                                            $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['tencalam']; ?></td>
                                        <td><?php echo $row['tenvitri']; ?></td>
                                        <td>
                                            <?php 
                                            if($row['id'] == 1){
                                                $mucluong = mysqli_query($conn, "SELECT luongphache FROM nguoidung WHERE id = $idNguoiDung");
                                            } elseif($row['id'] == 2){
                                                $mucluong = mysqli_query($conn, "SELECT luongphucvu FROM nguoidung WHERE id = $idNguoiDung");
                                            }
                                            $r = mysqli_fetch_array($mucluong);
                                            echo $r[0];
                                            ?>
                                        </td>
                                        <td>
                                          <?php echo $row[9] . " -> " . $row[10] ?>
                                        </td> 
                                        <td><?php echo date('d-m-Y', strtotime($row['ngaydangky'])); ?></td>
                                        <td><?php echo number_format($row['tien'], 0, ',', '.') . ' đ';
                                        $tamtinh = $tamtinh + $row['tien'];                                    
                                        ?></td>
                                        <td><?php echo number_format($row['phat'], 0, ',', '.') . ' đ';
                                        $tongphat = $tongphat + $row['phat'];
                                        ?></td>
                                        <td style='max-width: 200px;'><?php echo $row['ghichu']; ?></td>
                                        
                                        <td>
                                            <?php
                                            if($row['dahoanthanh'] == 1){
                                                $total = $row['tien'] - $row['phat'];
                                                $tongtien = $tongtien + $total;
                                                echo number_format($total, 0, ',', '.') . ' đ';
                                            } else {
                                                if($row['checkin'] == '00:00:00'){
                                                    echo "<p style='color:red'>Nhân viên chưa check-in</p>";
                                                    echo "<button class='btn btn-warning' onclick='CheckIn($idNguoiDung, {$row['ID']})'>Check-In cho nhân viên</button>";
                                                    echo "<br/>";
                                                    echo "<b>0 đ</b>";
                                                } elseif($row['checkout'] == '00:00:00'){
                                                    echo "<p style='color:red'>Nhân viên chưa check-out</p>";
                                                    echo "<button class='btn btn-warning' onclick='CheckOut($idNguoiDung, {$row['ID']})'>Check-Out cho nhân viên</button>";
                                                    echo "<br/>";
                                                    echo "<b>0 đ</b>";
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <?php 
                                        }
                                    }
                                    ?>
                                    <?php
                                    $ungLuong = mysqli_query($conn, "SELECT * FROM ungluong WHERE idnguoidung = $idNguoiDung AND ngay BETWEEN '$first' AND '$last'");
                                    while($row = mysqli_fetch_array($ungLuong)){?>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td><?php echo $row['ngay'] ?></td>
                                            <td colspan="2"></td>
                                            <td><?php echo $row['lido'] ?></td>
                                            <td></td>
                                            <td><?php $ungluong = $ungluong + $row['sotien']; echo number_format( $row['sotien'], 0, ',', '.') . ' đ'; ?></td>
                                        </tr>
                                    <?php    
                                    }
                                    ?>
                                <tr>
                                    <td class='text-left' colspan='6'><b>Tổng</b></td>
                                    <td><b><?php echo number_format( $tamtinh, 0, ',', '.') . ' đ' ?></b></td>
                                    <td><b><?php echo number_format( $tongphat, 0, ',', '.') . ' đ' ?></b></td>
                                    <td></td>
                                    <td><b><?php echo number_format($tongtien, 0, ',', '.') . ' đ' ?></b></td>
                                    <td><b><?php echo number_format( $ungluong, 0, ',', '.') . ' đ' ?></b></td>
                                   
                                </tr>
                                <tr style='color: red'>
                                    <td colspan='1'><b>Thanh toán</b></td>
                                    <td colspan='10'><p>Công thức tính : (Tổng thực nhận) - (Ứng lương)</p>
                                                    <p><b><?php echo number_format($tongtien - $ungluong, 0, ',', '.') . ' đ'; ?></b> </p>
                                </td>
                                </tr>
                                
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
    function CheckIn(idNguoiDung, idCaLamDaDangKy) {
        var data = {
            idNguoiDung: idNguoiDung,
            idCaLamDaDangKy: idCaLamDaDangKy
        };
        // Perform AJAX request
        $.ajax({
            url: 'checkin.php',
            type: 'POST',
            data: data,
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status === "success") {
                    alert('Check-In Thành Công!');
                    window.location.href = 'chitietnhanvien.php?id=<?php echo $idNguoiDung ?>';
                } else {
                    alert(jsonResponse.message);
                }
            },

        });
    }
    function CheckOut(idNguoiDung, idCaLamDaDangKy) {
        var data = {
            idNguoiDung: idNguoiDung,
            idCaLamDaDangKy: idCaLamDaDangKy
        };
        // Perform AJAX request
        $.ajax({
            url: 'checkout.php',
            type: 'POST',
            data: data,
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status === "success") {
                    alert('Check-Out Thành Công!');
                    window.location.href = 'chitietnhanvien.php?id=<?php echo $idNguoiDung ?>';
                } else {
                    alert(jsonResponse.message);
                }
            },

        });
    }
    </script>
   
    

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>
    <script>
    // Hàm chuyển hướng khi chọn tháng
    document.getElementById('month-select').addEventListener('change', function() {
        const month = this.value; // Lấy giá trị tháng đã chọn
        const url = 'chitietnhanvien.php?id=<?php echo $_GET['id'] ?>' + `&month=${month}`; // Tạo URL mới
        window.location.href = url; // Chuyển hướng đến URL mới
    });
</script>

</body>

</html>