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
    <style>
        body {
            background: #d3f1d3;
        }

        #layoutSidenav_content {
            display: flex;
            justify-content: center;
            /* Center horizontally */
            align-items: center;
            /* Center vertically */
            height: 100vh;
            /* Make the container full height */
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
        <div id="layoutSidenav_content" class="pt-5">
            <main style="padding-top: 20px;" class="bg-white col-md-6 rounded shadow-sm">
                <div class="container-fluid px-4">
                    <div class="form-group bg-white pb-2">
                        <h3 class="text-center">Chỉnh Sửa Sự Kiện</h3>
                        <div class="row">
                            <div class="col-12 col-md-6 mt-5">
                                <label for="">Tên sự kiện</label>
                                <input type="text" name="tensukien
                                " id="tensukien" value="" class="form-control mt-1" required>
                                <label for="" class="mt-2">Loại sự kiện</label>
                                <select class="form-select" id="loai" name="loai">
                                </select>
                                <label for="" class="mt-2">Thời gian</label>
                                <input class="form-control" type="datetime-local" name="thoigian" id="thoigian"><br />
                                <label for="" class="mt-2">Ghi chú</label><br />
                                <textarea class="form-control" rows="5" name="ghichu" id="ghichu">

                                </textarea>

                            </div>
                            <div class="col-md-6 col-12 mt-5 d-flex justify-content-center align-items-center">
                                <img style="width: 100%;" src="./assets/logo_clb.png" alt="Anh-avatar-hoat-hinh-de-thuong-xinh-xan-removebg-preview" alt="">
                            </div>
                        </div>
                        <div class="text-center mt-5"><button class="btn btn-success text-uppercase" style="font-weight : 800" onclick="updateEvent(<?php echo $_GET['id']; ?>)">Chỉnh sửa Sự Kiện</button></div>
                    </div>

                </div>
            </main>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const urlParams = new URLSearchParams(window.location.search);
            const eventId = urlParams.get('id');

            if (eventId) {
                await fetchEventData(eventId);
            } else {
                console.error('No ID found in the URL.');
            }
        });
        async function fetchEventData(eventId) {
            try {
                const response = await fetch(`<?php echo $urlApi ?>/eventdetail/${eventId}`);
                const eventData = await response.json();

                document.getElementById('tensukien').value = eventData.tensukien;
                document.getElementById('thoigian').value = eventData.thoigian;
                document.getElementById('ghichu').value = eventData.ghichu;

                fetchData(eventData.loai);


            } catch (error) {
                console.error('Error fetching data:', error);
            }
        }
        async function fetchData(selected) {
            try {
                const response = await fetch('<?php echo $urlApi ?>/loai'); // Replace with your API endpoint

                // Check if the response is OK
                if (!response.ok) {
                    throw new Error(`Error fetching data: ${response.status}`);
                }

                const loais = await response.json();
                let listLoai = document.getElementById('loai');
                listLoai.innerHTML = '';

                loais.forEach(loai => {
                    // Create a new option element
                    const option = document.createElement('option');
                    option.value = loai.id;
                    option.textContent = loai.ten;

                    if (String(selected) === String(loai.id)) {
                        option.selected = true;
                    }
                    listLoai.appendChild(option);
                });
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        }


        async function updateEvent(eventId) {
            const selectElement = document.getElementById('loai');
            const tensukien = document.getElementById('tensukien').value;
            const loai = selectElement.value;
            const ghichu = document.getElementById('ghichu').value;
            const thoigian = document.getElementById('thoigian').value;

            if (!tensukien || !loai) {
                alert('Vui lòng điền đầy đủ thông tin.');
                return;
            }

            const eventData = {
                tensukien,
                loai,
                thoigian,
                ghichu
            };
            const isConfirmed = confirm('Xác nhận chỉnh sửa sự kiện');
            if (!isConfirmed) {
                return;
            }

            try {
                const response = await fetch(`<?php echo $urlApi ?>/events/${eventId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(eventData)
                });

                const result = await response.json();
                alert('Sửa thành công!');
                window.location.href = "sukien.php";
            } catch (error) {
                alert('Cập nhật không thành công, vui lòng thử lại.');
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>


</body>

</html>