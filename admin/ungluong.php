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
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $hoTen = $_COOKIE['hoTen'];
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
                        <h1 class="h3 mb-0 text-gray-800">Ứng lương nhân viên</h1>
                    </div>
                    
                    <br><br>
                    <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <p>Chọn nhân viên</p>
                        <?php
                        $query = "SELECT id, hoten FROM nguoidung";
                        $stmt = $conn->prepare($query);
                        if ($stmt === false) {
                            die('Prepare failed: ' . $conn->error);
                        }
                        $executeSuccess = $stmt->execute();
                        if (!$executeSuccess) {
                            die('Execute failed: ' . $stmt->error);
                        }
                        $result = $stmt->get_result();
                        ?>

                        <select name="nguoidung" id="nguoidung" class='form-control'>
                            <?php 
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['hoten']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No users available</option>';
                            }
                            ?>
                        </select>

                        <?php
                        $stmt->close();
                        ?>
                        <br/>
                        <p>Ngày ứng tiền</p>
                        <input type="date" id='ngay' class='form-control' name="ngay">
                        <br/>
                        <p>Số tiền ứng</p>
                        <input class='form-control' id='sotien' type="number" name='sotien' placeholder='100.000 đ'>
                        <br/>
                        <p>Lí do</p>
                        <textarea id="lido" class="form-control" placeholder="Lí do ứng tiền..."></textarea>
                        <br/>
                        <button class='btn btn-success' onclick="UngLuong('<?php echo $hoTen; ?>')">Xác Nhận Ứng Tiền</button>
                        <br><br>

                    </div>
                    <div class="col-md-6 col-sm-12">
                        <table class='table table-bordered bg-white'>
                            <thead>
                            <tr>
                                <th class='text-center' colspan='5'>LỊCH SỬ ỨNG LƯƠNG</th>
                                </tr>
                                <tr>
                                    <th>STT</th>
                                    <th>Nội dung</th>
                                    <th>Lí do</th>
                                    <th>Ngày</th>
                                    <th>Số tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $i = 0;
                            $query = mysqli_query($conn, "SELECT * FROM ungluong ORDER BY id DESC");
                            while ($row = mysqli_fetch_array($query)){
                            $i++;
                            ?>
                                <tr>
                                    <td><?php echo $i;  ?></td>
                                    <td><?php echo $row['ghichu'];  ?></td>
                                    <td><?php echo $row['lido'];  ?></td>
                                    <td><?php echo $row['ngay'];  ?></td>
                                    <td><?php echo number_format($row['sotien'], 0, ',', '.') . ' đ';  ?></td>
                                </tr>
                                <?php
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
                    <a class="btn btn-primary" href="../logout.php">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>
    <script>
function UngLuong(hoTen) {
    var selectElement = document.getElementById('nguoidung');

    var idNhanVien = selectElement.value;
    var hoTenNhanVien = selectElement.options[selectElement.selectedIndex].text;

    var ngay = document.getElementById('ngay').value;
    var soTien = document.getElementById('sotien').value;
    var liDo = document.getElementById('lido').value;
    // Create the data object
    var data = {
        hoTen: hoTen,
        idNhanVien: idNhanVien,
        hoTenNhanVien: hoTenNhanVien,
        ngay: ngay,
        soTien: soTien,
        liDo : liDo
    };

    $.ajax({
        url: 'processUngLuong.php',
        type: 'POST',
        data: data,
        success: function(response) {
            try {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.status === "success") {
                    alert('Ứng lương thành công!');
                    window.location.href = 'ungluong.php';
                } else {
                    alert(jsonResponse.message);
                }
            } catch (e) {
                alert('Error parsing response: ' + e.message);
            }
        },
        error: function(xhr, status, error) {
            alert('AJAX request failed: ' + error);
        }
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

    <!-- Page level plugins -->

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>
    
</body>

</html>