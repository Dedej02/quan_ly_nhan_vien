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
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/phache.css" rel="stylesheet">
    <style>
        nav ul {
        display: flex;
        justify-content: center;
        list-style-type: none;
        padding: 0;
        }

        nav ul li {
            margin: 0 10px;
            padding: 10px;
            cursor: pointer;
        }

    </style>
</head>


<body id="page-top">
    
<?php
    include  '../connect.php';
    
    $idNguoiDung = $_COOKIE['idNguoiDung'];
    $idvitri = 1;
    $ca = mysqli_query($conn,"SELECT * FROM calam WHERE idvitri = $idvitri");

    $currentDate = new DateTime();

    $dateString = $currentDate->format('Y-m-d');
    $timeNowString = $currentDate->format('H:m:s');
    $currentDate = date('Y-m-d');
    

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
                        <h1 class="h3 mb-0 text-gray-800">Điểu chỉnh ca làm việc pha chế</h1>
                       
                    </div>
                    
                    <br><br>
                    <div class="col-lg-12">
                    <div class="table-responsive">
                    <nav>
                        <ul id="weekNav">
                            <li id="previousWeek" class="btn btn-secondary"></li>
                            <li id="currentWeek" class="btn btn-primary highlight"></li>
                            <li id="nextWeek" class="btn btn-secondary"></li>
                        </ul>
                    </nav>

                    <?php
                        // Calculate the week number (previous week)
                        if(isset($_GET['week'])){
                            $weekNumber = $_GET['week'];
                        }else{
                            $weekNumber = date("W") - 1; //week now
                        }
                        
                        

                        // Get the start of the year
                        $startOfYear = new DateTime("first day of January this year");

                        // Calculate the start of the week
                        $startOfWeek = clone $startOfYear;
                        $startOfWeek->modify("+$weekNumber week");
                        $startOfWeek->modify('monday this week');

                        // Clone $startOfWeek to calculate the end of the week
                        $endOfWeek = clone $startOfWeek;
                        $endOfWeek->modify('sunday this week');

                        // Format the start and end of the week for SQL query
                        $startOfWeekFormatted = $startOfWeek->format('Y-m-d');
                        $endOfWeekFormatted = $endOfWeek->format('Y-m-d');

                        // Perform the database query
                        $nhanvien = mysqli_query($conn, 
                            "SELECT nguoidung.*, 
                                    COUNT(dangkycalam.id) AS registration_count 
                            FROM nguoidung 
                            LEFT JOIN dangkycalam 
                            ON dangkycalam.idnguoidung = nguoidung.id 
                            AND dangkycalam.ngaydangky BETWEEN '$startOfWeekFormatted' AND '$endOfWeekFormatted' 
                            WHERE nguoidung.vaitro = 1 
                            GROUP BY nguoidung.id;"
                        );

                        // Define the days of the week
                        $days = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ Nhật'];

                        // Initialize an empty array for dates
                        $dates = []; 

                        // Loop through each day of the week and calculate the date
                        foreach ($days as $index => $day) {
                            $currentDate = clone $startOfWeek;
                            $currentDate->modify("+$index day");
                            $dates[] = $currentDate->format('Y-m-d');
                        }

                        ?>

                        <table class="table table-bordered bg-white">
                            <thead>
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
                                        $nhanviendadangky = mysqli_query($conn, "SELECT nguoidung.hoten, dangkycalam.idnguoidung, dangkycalam.ID, nguoidung.color, dangkycalam.ngaydangky
                                        FROM nguoidung
                                        JOIN dangkycalam ON nguoidung.id = dangkycalam.idnguoidung 
                                        WHERE dangkycalam.ngaydangky = '$date' 
                                        AND dangkycalam.idcalam = '$idCalam' AND dangkycalam.idvitri = '$idvitri'");
                                        if (mysqli_num_rows($nhanviendadangky) > 0){
                                            echo '<td>';
                                            while ($r = mysqli_fetch_array($nhanviendadangky)){
                                                echo "<div>";
                                                echo "<button class='btn btn-primary' style='background-color: #{$r[3]}; border : none'>{$r[0]}</button>";
                                                
                                               // if($dateString <= $r[4]){
                                                //     echo "<button class='btn' onclick=\"deleteCaLam('{$r[2]}')\"><i class='fa fa-trash'></i></button>";
                                                // }
                                                echo "<button class='btn' onclick=\"deleteCaLam('{$r[2]}')\"><i class='fa fa-trash'></i></button>";
                                                echo "</div>";
                                                echo "<br/>";
                                            }
                                            if($dateString == $date){
                                                echo "<button class='btn btn-success' onclick=\"openFormBoSung('{$row['tencalam']}', '$date',  $idCalam)\">Bổ Sung</button>";
                                            }else{
                                                if($dateString > $date){
                                                    echo "<button class='btn text-primary' onclick=\"openFormBoSungOld('{$row['tencalam']}',  '$date', '{$row['thoigianbatdau']}', '{$row['thoigianketthuc']}', '{$row['maca']}')\"><b>Bổ Sung Đặc Biệt</b></button>";
                                                }else{
                                                    echo "<button class='btn btn-success' onclick=\"openFormBoSung('{$row['tencalam']}', '$date',  $idCalam)\">Bổ Sung</button>";
                                                }
                                            }
                                            
                                            echo '</td>';
                                        }else{
                                            echo '<td>';
                                            echo "<button class='btn text-danger'><b>Trống</b></button><br/><br/>";
                                            if($dateString == $date){
                                                echo "<button class='btn btn-success' onclick=\"openFormBoSung('{$row['tencalam']}', '$date',  $idCalam)\">Bổ Sung</button>";
                                            }else{
                                                if($dateString > $date){
                                                    echo "<button class='btn text-primary' onclick=\"openFormBoSungOld('{$row['tencalam']}',  '$date', '{$row['thoigianbatdau']}', '{$row['thoigianketthuc']}', '{$row['maca']}')\"><b>Bổ Sung Đặc Biệt</b></button>";
                                                }else{
                                                    echo "<button class='btn btn-success' onclick=\"openFormBoSung('{$row['tencalam']}', '$date',  $idCalam)\">Bổ Sung</button>";
                                                }
                                            }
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
                    <a class="btn btn-primary" href="../logout.php">Đăng xuất</a>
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
    function openFormBoSung(ca, ngay, idca) {
        document.getElementById("myFormBoSung").style.display = "block";
        document.getElementById("calamBoSung").textContent= ca + " | Ngày : " + ngay;
        document.getElementById("idcaBoSung").value= idca;
        document.getElementById("ngayBoSung").value= ngay;
    }
    function closeFormBoSung() {
        document.getElementById("myFormBoSung").style.display = "none";
    }
    </script>
    <script>
        function openFormBoSungOld(ca, ngay, thoigianbatdau, thoigianketthuc, idcaold) {
            document.getElementById("myFormBoSungOld").style.display = "block";
            document.getElementById("calamold").textContent= ca + " | Ngày : " + ngay;
            document.getElementById("thoigianbatdau").value = thoigianbatdau;
            document.getElementById("thoigianketthuc").value = thoigianketthuc;
            document.getElementById("idcaold").value = idcaold;
            document.getElementById("ngaydangkyold").value = ngay;
        }
        function closeFormBoSungOld() {
            document.getElementById("myFormBoSungOld").style.display = "none";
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
                window.location.href = 'phache.php';
            } else {
                alert(jsonResponse.message);
            }
        },
        
        });
    }
    function deleteCaLam(id) {
        if (confirm("Xác nhận xoá") == true) {
            var deletedata = {
                 id: id
            };
            $.ajax({
            url: 'deleteCaLam.php',
            type: 'POST',
            data: deletedata,
            success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Xoá thành công!');
                window.location.href = window.location.href;
            } else {
                alert(jsonResponse.message);
            }
            },

            });
        } else {
        
        }
    
    }
    function themCaLamCu() {
        if (confirm("Vui lòng kiểm tra đầy đủ thông tin trước khi cập nhật") == true) {
            var nhanvienSelect = document.getElementById('nhanvien');
            var idNguoiDung = nhanvienSelect.value;
            var thoigianbatdau = document.getElementById('thoigianbatdau').value;
            var thoigianketthuc = document.getElementById('thoigianketthuc').value;
            var idCaLam = document.getElementById("idcaold").value;
            var ngayDangKy = document.getElementById("ngaydangkyold").value;
            var dataOld = {
                 idNguoiDung: idNguoiDung,
                 thoigianbatdau : thoigianbatdau,
                 thoigianketthuc : thoigianketthuc,
                 idCaLam : idCaLam,
                 idViTri : <?php echo $idvitri ?>,
                 ngayDangKy : ngayDangKy
            };
            $.ajax({
            url: 'themCaLamCu.php',
            type: 'POST',
            data: dataOld,
            success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.status === "success") {
                alert('Thêm thành công!');
                var currentURL = window.location.href;
                window.location.href = currentURL;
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


    <div class="form-popup-bosung" id="myFormBoSung">
    <form action="" method="post" class="form-container">
        <h3>Bổ sung nhân viên vào ca</h3>
        <p>Chọn nhân viên bạn muốn bổ sung</p>
        <p id="calamBoSung"></p>
        <input type="text" name="idcaBoSung" id="idcaBoSung" style='display:none'>
        <input type="text" name="ngayBoSung" id="ngayBoSung" style='display:none'>
        <?php 
        $sql = mysqli_query($conn, "SELECT * FROM nguoidung WHERE id != $idNguoiDung");
        while ($row = mysqli_fetch_array($sql)){
        ?>
        <input type="radio" id= "<?php echo $row['id'] ?>" name="nhanvienBoSung" value="<?php echo $row['id']; ?>">
        <label for="<?php echo $row['id'] ?>"><?php echo $row['hoten']; ?></label><br>
        
        <?php
        }
        ?>
        <button type="submit" name="dieuKhienBoSung" class="btn btn-success">Xác nhận</button>
        <button type="button" class="btn cancel" onclick="closeFormBoSung()">Đóng</button>
    </form>
    </div>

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
        <input type="radio" id= "" name="nhanvien" value="Huỷ">
        <label for="">Huỷ Đăng Ký</label><br>
        <button type="submit" name="dieuKhienCa" class="btn btn-success">Xác nhận</button>
        <button type="button" class="btn cancel" onclick="closeForm()">Đóng</button>
    </form>
    </div>
    <div class="form-popup" id="myFormBoSungOld">
    <form action="" method="post" class="form-container">
        <h3>Bổ sung ca</h3>
        <p>Chọn nhân viên</p>
        <p id="calamold"></p>
        <input type="text" name="idcaold" id="idcaold" style='display:none'>
        <input type="date" name="ngaydangkyold" id="ngaydangkyold" style='display:none'>
        <?php 
        $sql = mysqli_query($conn, "SELECT * FROM nguoidung WHERE id != $idNguoiDung");
        ?>
        <select class="form-control" name="nhanvien" id="nhanvien">
            <?php while ($row = mysqli_fetch_array($sql)): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['hoten']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br>
        <p>Thời gian làm việc</p>
        <label for="thoigianbatdau">Thời gian bắt đầu</label>
        <input class="form-control" type="time" name="thoigianbatdau" id="thoigianbatdau">
        <label for="thoigianketthuc">Thời gian kết thúc</label>
        <input class="form-control" type="time" name="thoigianketthuc" id="thoigianketthuc">
        <br>
        <button type="submit" name="themCaLamOld" class="btn btn-success" onclick="themCaLamCu()">Xác nhận</button>
        <button type="button" class="btn cancel" onclick="closeFormBoSungOld()">Đóng</button>
    </form>
    </div>
    <?php 
    
    if(isset($_POST['dieuKhienCa'])){
        if(isset($_POST['nhanvien'])){
            if($_POST['nhanvien'] == "Huỷ"){
                $idCa = $_POST['idca'];
                $sql = mysqli_query($conn, "DELETE FROM dangkycalam WHERE ID = $idCa");
                if($sql){
                    echo "<script>window.location.href='phache.php'</script>";
                    exit();
                }
            }else{
                $newId = $_POST['nhanvien'];
                $idCa = $_POST['idca'];
                $sql = mysqli_query($conn, "UPDATE dangkycalam SET idnguoidung = $newId WHERE ID = $idCa");
                if($sql){
                    echo "<script>window.location.href='phache.php'</script>";
                    exit();
                }
            }
        }else{
            echo "<script>alert('Chọn nhân viên muốn chuyển ca');</script>";
            exit();
        }
    }
    
    ?>
    <?php 
    require_once("../components/tinhLuongTamThoi.php");

    if(isset($_POST['dieuKhienBoSung'])){
    $idViTri = 1;
    $idViTriConLai = 2;

    if(isset($_POST['nhanvienBoSung'])){
        $idcalam = $_POST['idcaBoSung'];
        $ngay = $_POST['ngayBoSung'];
        $idnhanvien = $_POST['nhanvienBoSung'];

        $check = mysqli_query($conn, "SELECT * 
            FROM dangkycalam 
            WHERE ngaydangky = '$ngay' 
            AND (idvitri = $idViTriConLai OR idvitri = $idViTri)
            AND idnguoidung = $idnhanvien AND idcalam = $idcalam");
        if(mysqli_num_rows($check) > 0){
            echo "<script>
                    alert('Nhân viên này đã làm việc ở ca làm này rồi');
                    </script>";

            exit();
        } else {
            // Thêm thông tin đăng ký ca làm vào cơ sở dữ liệu
            $insertQuery = "
                INSERT INTO dangkycalam (ngaydangky, idvitri, idnguoidung, idcalam) 
                VALUES ('$ngay', '$idViTri', '$idnhanvien', '$idcalam')
            ";
            $sql = mysqli_query($conn, $insertQuery);

            if($sql){
                // Lấy ID của đăng ký ca làm vừa thêm
                $getIdCaDaDangKyQuery = "
                    SELECT ID 
                    FROM dangkycalam 
                    WHERE ngaydangky = '$ngay' 
                      AND idvitri = $idViTri 
                      AND idnguoidung = $idnhanvien 
                      AND idcalam = $idcalam
                ";
                $getIdCaDaDangKy = mysqli_fetch_array(mysqli_query($conn, $getIdCaDaDangKyQuery));
                $idCaLamDaDangKy = $getIdCaDaDangKy[0];

                // Tính toán lương tạm thời và thêm vào bảng lương
                $tien = tinhLuongTamThoi($idnhanvien, $idcalam, $idViTri, $conn);
                $insertLuongQuery = "
                    INSERT INTO luong (iddangkycalam, idcalam, idnguoidung, tien) 
                    VALUES ($idCaLamDaDangKy, $idcalam, $idnhanvien, $tien)
                ";
                $sql_1 = mysqli_query($conn, $insertLuongQuery);

                if($sql_1){
                    echo "<script>
        window.location.href='phache.php';
      </script>";
                }
            }
        }
    } else {
        echo "<script>alert('Chọn nhân viên muốn bổ sung');</script>";
        exit();
    }
}
?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const weekNav = document.getElementById("weekNav");

    // Set the current date to Vietnam time (UTC+7)
    const currentDate = new Date().toLocaleString("en-US", { timeZone: "Asia/Ho_Chi_Minh" });
    const vietnamDate = new Date(currentDate);

    // Get the week number from the URL, or use the current week number
    const urlParams = new URLSearchParams(window.location.search);
    const weekFromUrl = urlParams.get('week');
    const currentWeekNumber = weekFromUrl ? parseInt(weekFromUrl, 10) : getVietnamWeekNumber(vietnamDate);

    // Calculate previous, current, and next weeks
    const previousWeekNumber = currentWeekNumber - 1;
    const nextWeekNumber = currentWeekNumber + 1;

    // Calculate start dates of the weeks
    const startOfWeek = getStartOfWeekFromWeekNumber(vietnamDate, currentWeekNumber);
    const previousWeekStart = new Date(startOfWeek);
    previousWeekStart.setDate(previousWeekStart.getDate() - 7);
    const nextWeekStart = new Date(startOfWeek);
    nextWeekStart.setDate(nextWeekStart.getDate() + 7);

    // Set week labels and add click event listeners
    setWeekOption("previousWeek", previousWeekNumber, previousWeekStart);
    setWeekOption("currentWeek", currentWeekNumber, startOfWeek, true); // Highlight this week
    setWeekOption("nextWeek", nextWeekNumber, nextWeekStart);
});

function getVietnamWeekNumber(date) {
    const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
    const dayOfWeek = firstDayOfYear.getDay(); // 0 (Sun) to 6 (Sat)
    const firstMondayOfYear = new Date(firstDayOfYear);
    firstMondayOfYear.setDate(firstMondayOfYear.getDate() + (dayOfWeek === 0 ? 1 : (8 - dayOfWeek)));

    const dayDifference = Math.floor((date - firstMondayOfYear) / 86400000);
    return Math.floor(dayDifference / 7) + 1;
}

function getStartOfWeekFromWeekNumber(date, weekNumber) {
    const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
    const dayOfWeek = firstDayOfYear.getDay();
    const firstMondayOfYear = new Date(firstDayOfYear);
    firstMondayOfYear.setDate(firstMondayOfYear.getDate() + (dayOfWeek === 0 ? 1 : (8 - dayOfWeek)));
    return new Date(firstMondayOfYear.setDate(firstMondayOfYear.getDate() + (weekNumber - 1) * 7));
}

function formatDate(date) {
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

function setWeekOption(elementId, weekNumber, weekStartDate, highlight = false) {
    const element = document.getElementById(elementId);
    element.textContent = `Tuần ${weekNumber} (${formatDate(weekStartDate)})`;
    element.addEventListener("click", function () {
        window.location.href = `phache.php?week=${weekNumber}`;
    });

    if (highlight) {
        element.classList.add("highlight");
    }
}

</script>

</body>

</html>