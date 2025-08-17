<?php 
session_start();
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
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    

</head>
<?php
include '../connect.php';

$currentDate = date('Y-m-d');
$monday = date('Y-m-d', strtotime('monday this week', strtotime($currentDate)));
$sunday = date('Y-m-d', strtotime('sunday this week', strtotime($currentDate)));

// Truy vấn để lấy danh sách nhân viên và số lần đăng ký ca làm trong tuần hiện tại
$query = "
    SELECT nguoidung.*, 
       COUNT(dangkycalam.id) AS registration_count 
FROM nguoidung 
LEFT JOIN dangkycalam 
    ON dangkycalam.idnguoidung = nguoidung.id 
    AND dangkycalam.ngaydangky BETWEEN '$monday' AND '$sunday' 
WHERE nguoidung.vaitro = 1 
GROUP BY nguoidung.id 
ORDER BY registration_count DESC;
";
$nhanvien = mysqli_query($conn, $query);

$mondayNext = date('Y-m-d', strtotime('monday next week', strtotime($currentDate)));
$sundayNext  = date('Y-m-d', strtotime('sunday next week', strtotime($currentDate)));

$queryNext = "
    SELECT nguoidung.*, 
       COUNT(dangkycalam.id) AS registration_count 
FROM nguoidung 
LEFT JOIN dangkycalam 
    ON dangkycalam.idnguoidung = nguoidung.id 
    AND dangkycalam.ngaydangky BETWEEN '$mondayNext' AND '$sundayNext' 
WHERE nguoidung.vaitro = 1 
GROUP BY nguoidung.id 
ORDER BY registration_count DESC;

";
$nhanvienNext = mysqli_query($conn, $queryNext);

if (!$nhanvien) {
    die("Query failed: " . mysqli_error($conn));
}
?>


<body id="page-top">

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
                     <?php
                        $weekNumber = date("W") - 1;
                     ?>
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800">Tuần <?php echo $weekNumber; ?> ( <?php echo $monday ?> -> <?php echo $sunday ?>)</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <?php
                        while($row = mysqli_fetch_array($nhanvien)){ ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <?php echo $row['hoten'] ?></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $row['registration_count']; ?> ca</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php   
                           }
                        ?>

                    </div>

                    <?php
                        $weekNumberNext = date("W");
                     ?>
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h5 mb-0 text-gray-800">Tuần <?php echo $weekNumberNext; ?> ( <?php echo $mondayNext ?> -> <?php echo $sundayNext ?>)</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <?php
                        while($row = mysqli_fetch_array($nhanvienNext)){ ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <?php echo $row['hoten'] ?></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $row['registration_count']; ?> ca</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php   
                           }
                        ?>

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
                    <a class="btn btn-primary" href="logout">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.js"></script>

</body>

</html>