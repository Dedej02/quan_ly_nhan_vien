<?php
if ($_COOKIE['loggin'] != true) {
    echo "<script>alert('Vui lòng đăng nhập trước khi sử dụng hệ thống')</script>";
    echo "<script>window.location.href='login.php'</script>";
}
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>VKU ESPORTS | Sự Kiện</title>
    <link rel="icon" type="image/x-icon" href="./assets/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .old {
            color: red;
        }

        .middleaged {
            color: blue;
        }

        .young {
            color: green;
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">VKU ESPORTS</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <!-- <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li> -->
                    <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <?php include 'header.php'; ?>
        </div>
        <div id="layoutSidenav_content">
            <main style="padding-top: 20px;" class="bg-white">
                <div class="container-fluid px-4">
                    <h3 class="text-center mt-2"><b>QUẢN LÝ SỰ KIỆN</b></h3>
                    <a class="btn btn-success mb-3" href="themsukien.php">Thêm Sự Kiện</a>

                    <div class="row justify-content-center align-items-center" id="list-event">

                    </div>
                </div>
            </main>

        </div>
    </div>
    <script>
        async function deleteEvent(eventId) {
            const confirmDelete = confirm('Bạn có chắc chắn muốn xóa?');
            if (confirmDelete) {
                // Call the API to delete the member
                const response = await fetch(`<?php echo $urlApi ?>/events/${eventId}`, {
                    method: 'DELETE'
                });
                if (response.ok) {
                    alert('Xóa thành công!');
                    fetchData(); 
                } else {
                    alert('Error deleting member.');
                }
            }
        }
        // Function to fetch data and populate the table
        async function fetchData() {
            const response = await fetch('<?php echo $urlApi ?>/events'); // Replace with your API endpoint
            const data = await response.json(); // First, get the full data object
            console.log(data);

            let totalThanhVien = data.totalThanhVien; // Get totalThanhVien
            let events = data.events; // Access the "events" array

            let listevent = document.getElementById('list-event');
            listevent.innerHTML = ''; // Clear existing content

            events.forEach((event, index) => {
                let row = `
            <div class="col-12 col-md-3 me-md-5 mb-3 row">
                    <div class="col-4 col-md-4 d-flex justify-content-center align-items-center">
                        <img class="img-fluid" style="max-width: 130px; height : 140px" src="./assets/logo.png" alt="Event image">
                    </div>
                    <div class="col-8 col-md-8 d-flex flex-column justify-content-between">
                        <div>
                            <span class="text-uppercase mt-2"><b>${event.tensukien}</b></span>
                            
                            <span class="d-block" style="font-size: 12px;">${event.thoigian} | ID: ${event.id}</span>
                            <span class="d-block" style="font-size: 12px;">
                                Thể loại: <span style="font-size: 16px;"><b>${event.ten}</b></span>
                            </span>
                            <span class="d-block" style="font-size: 12px;">
                                Có mặt: <span style="font-size: 16px;"><b>${event.checkin}</b></span> 
                                - Phép : <span style="font-size: 16px;"><b>${event.phep}</b></span>
                                - Vắng: <span style="font-size: 16px;"><b>${totalThanhVien - event.checkin}</b></span>
                            </span>

                        </div>
                        <div class="text-end">
                            <a href="chinhsuasukien.php?id=${event.id}" class="btn btn-primary" style="font-weight: 900 ;height: 30px; font-size: 13px; padding-top: 5px;">SỬA</a>
                            <button class="btn btn-danger" style="font-weight: 900 ;height: 30px; font-size: 13px; padding-top: 5px;" onclick="deleteEvent(${event.id})">XÓA</button>
                            <a class="btn btn-success mt-2 mb-2 text-uppercase" style="font-weight: 900 ;height: 30px; font-size: 13px; padding-top: 5px;" href="diemdanh.php?id=${event.id}">Điểm Danh</a>
                        </div>
                    </div>
            </div>
        `;
                listevent.innerHTML += row;
            });
        }
        document.addEventListener('DOMContentLoaded', fetchData);
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>


</body>

</html>