<?php
if (!isset($content) || !is_string($content)) {
    throw new InvalidArgumentException('The admin layout requires a valid content view.');
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= rtrim(_LINK, '/') ?>/">
    <title>EduBridge Admin</title>
    <link rel="stylesheet" href="app/public/vendor/bootstrap-jquery/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="app/public/vendor/bootstrap-jquery/jquery.min.js"></script>

    <style>
        /* Tăng độ đậm bóng đổ của class shadow và shadow-lg */
        :root {
            --bs-box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, .4);
            --bs-box-shadow-lg: .5rem 0 2.5rem rgba(0, 0, 0, .55);
        }
    </style>
</head>

<body class="bg-body-tertiary">
    <div class="d-lg-flex min-vh-100">
        <aside class="offcanvas-lg offcanvas-start col-lg-3 col-xl-2 shadow-lg sticky-lg-top align-self-lg-start vh-100 overflow-auto" id="sidebar" tabindex="-1" data-bs-theme="dark">
            <div class="offcanvas-header border-bottom">
                <span class="fw-bold fs-5">EduBridge</span>
                <button class="btn-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Đóng"></button>
            </div>

            <div class="offcanvas-body flex-column p-0">
                <div class="bg-primary-subtle bg-gradient p-3 w-100 min-vh-100 ">
                    <a class="d-none d-lg-flex align-items-center gap-2 mb-3 px-2 fs-5 fw-bold text-white text-decoration-none" href="quan-ly.html">
                        <i class="bi bi-mortarboard-fill badge bg-primary text-white rounded-3 p-2 shadow"></i> EduBridge
                    </a>

                    <nav class="nav nav-pills flex-column gap-1 w-100" id="menu">
                        <small class="text-uppercase text-white-50 fw-semibold px-3 pt-2">Tổng quan</small>
                        <a class="nav-link link-light rounded-3" href="quan-ly.html"><i class="bi bi-grid me-3"></i>Dashboard</a>

                        <small class="text-uppercase text-white-50 fw-semibold px-3 pt-3">Quản lý</small>
                        <a class="nav-link link-light rounded-3 d-flex align-items-center" href="#classMenu" data-bs-toggle="collapse" data-bs-target="#classMenu" role="button" aria-expanded="false">
                            <i class="bi bi-people me-3"></i>Quản lý lớp<i class="bi bi-chevron-down ms-auto small"></i>
                        </a>
                        <div class="collapse" id="classMenu">
                            <div class="nav flex-column border-start border-secondary ms-4 ps-2">
                                <a class="nav-link link-light rounded-3 py-1" href="quan-ly-lop-giao-vien.html">Lớp và giáo viên</a>
                                <a class="nav-link link-light rounded-3 py-1" href="admin/ClassTeacher/classrooms">Lớp</a>
                                <a class="nav-link link-light rounded-3 py-1" href="admin/ClassTeacher/teachers">Giáo viên</a>
                            </div>
                        </div>
                        <a class="nav-link link-light rounded-3" href="quan-ly-rap-phim.html"><i class="bi bi-building me-3"></i>Rạp phim</a>
                        <a class="nav-link link-light rounded-3" href="quan-ly-phim.html"><i class="bi bi-film me-3"></i>Phim</a>
                        <a class="nav-link link-light rounded-3" href="quan-ly-suat-chieu.html"><i class="bi bi-clock me-3"></i>Suất chiếu</a>
                        <a class="nav-link link-light rounded-3" href="quan-ly-bap-nuoc.html"><i class="bi bi-cup-straw me-3"></i>Bắp nước</a>
                        <a class="nav-link link-light rounded-3" href="quan-ly-voucher.html"><i class="bi bi-ticket-perforated me-3"></i>Voucher</a>

                        <small class="text-uppercase text-white-50 fw-semibold px-3 pt-3">Hệ thống</small>
                        <a class="nav-link link-light rounded-3" href="tra-cuu-ve.html"><i class="bi bi-search me-3"></i>Tra cứu vé</a>
                        <a class="nav-link link-light rounded-3" href="dang-xuat.html"><i class="bi bi-box-arrow-right me-3"></i>Đăng xuất</a>
                    </nav>
                </div>
            </div>
        </aside>

        <main class="flex-grow-1">
            <header class="sticky-top z-1 d-flex align-items-center gap-3 bg-white shadow px-3 px-sm-4 py-3">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Mở menu"><i class="bi bi-list"></i></button>
                <button class="btn btn-light d-none d-lg-inline-block" type="button" onclick="document.getElementById('sidebar').classList.toggle('d-lg-none')" aria-label="Ẩn hiện sidebar"><i class="bi bi-layout-sidebar"></i></button>

                <div class="d-none d-sm-block">
                    <div class="fw-semibold">Dashboard quản trị</div>
                    <small class="text-secondary">Chào mừng bạn quay lại</small>
                </div>

                <button class="btn btn-light rounded-circle position-relative ms-auto" type="button" aria-label="Thông báo">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle"></span>
                </button>
                <i class="bi bi-person-circle fs-2 text-primary"></i>
                <div class="d-none d-sm-block small">
                    <div class="fw-semibold">Quản trị viên</div>
                    <div class="text-secondary">Administrator</div>
                </div>
            </header>

            <div class="container-fluid p-3 p-sm-4">
                <?php $this->view($content, $sub ?? []); ?>
            </div>
        </main>
    </div>

    <script src="app/public/vendor/bootstrap-jquery/bootstrap.bundle.min.js"></script>
    <script src="app/public/js/confetti.js"></script>
    <script>
        // Tô sáng trang đang mở, tự xổ menu cha nếu là trang con
        $('#menu a[href]').filter(function() {
                return this.pathname.replace(/\/$/, '') === location.pathname.replace(/\/$/, '');
            }).addClass('active fw-semibold shadow').removeClass('link-light')
            .closest('.collapse').addClass('show').prev().attr('aria-expanded', 'true');
    </script>
</body>

</html>
<!-- bắn pháo hoa -->
<?php if (!empty($_SESSION['fireworks'])) {
    unset($_SESSION['fireworks']) ?>
    <script>
        Fireworks();
    </script>
<?php } ?>