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
    <link rel="icon" href="../img/favicon-32x32.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/phache.css" rel="stylesheet">
</head>


<body id="page-top">
    
<?php
    include  '../connect.php';
    $year = 2024;
    $month = date('m');

    $firstDate = new DateTime("$year-$month-01");
    $current = date('Y-m-d');

    $first = $firstDate->format('Y-m-d');

    $lastDate = new DateTime($firstDate->format('Y-m-d'));
    $lastDate->modify('last day of this month');

    $firstDateOfWeek = date('Y-m-d', strtotime('monday this week'));
    $lastDateOfWeek = date('Y-m-d', strtotime('sunday this week'));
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

                    <br/>
                    <div class="col-lg-12">
                    
                        <table class='table table-bordered bg-white'>
                            <thead>
                            <tr>
                                <th class='text-center' colspan='4'>XÁC NHẬN ĐƠN YÊU CẦU ĐỔI CA</th>
                                </tr>
                                <tr>
                                    <th>STT</th>
                                    <th>Nội dung</th>
                                    <th>Ngày</th>
                                    <th>Cho phép</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $i = 0;
                            $query = mysqli_query($conn, "SELECT vesom.*, dangkycalam.ngaydangky FROM vesom, dangkycalam WHERE vesom.iddangkycalamhientai = dangkycalam.ID AND dangkycalam.ngaydangky BETWEEN '$firstDateOfWeek' AND '$lastDateOfWeek'");
                            while ($row = mysqli_fetch_array($query)){
                            $i++;
                            ?>
                                <tr>
                                    <td><?php echo $i;  ?></td>
                                    <td><?php echo $row['noidung'];  ?></td>
                                    <td><?php echo $row['ngaydangky'];  ?></td>
                                    <?php if($row['dongy'] == 0){
                                        ?>
                                        <td>
                                        <button class='btn btn-success' onclick='ChoPhep(<?php echo $row["id"] ?>)'>Cho Phép</button>
                                        <button class='btn btn-danger' onclick='KhongDongY()'>Không Đồng Ý</button>
                                        </td>
                                        <?php
                                    } ?>
                                </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
                    <a class="btn btn-primary" href="../logout.php">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    function ChoPhep(id) {
    if (confirm("Xác Nhận Cho Phép") == true) {
        var data = {
            id: id
        };
        // Perform AJAX request
        $.ajax({
            url: 'xacnhan.php',
            type: 'POST',
            data: data,
            success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Xác nhận thành công!');
                window.location.href = 'xacnhandonxinphep.php';
            } else {
                alert(jsonResponse.message);
            }
        },
        
        });
    } else {
        
    }
    
    }
    </script>
    

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>
</body>

</html>