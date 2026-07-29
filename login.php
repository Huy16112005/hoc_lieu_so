<?php
session_start();
include "config/database.php";

if (isset($_SESSION['ma_nguoi_dung'])) {
    if (($_SESSION['vai_tro'] ?? '') === 'quan_tri_vien') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }

    exit();
}

$loi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ma_so_sinh_vien = trim($_POST['ma_so_sinh_vien']);
    $mat_khau = trim($_POST['mat_khau']);

    $sql = "SELECT * FROM nguoi_dung WHERE ma_so_sinh_vien = ? AND trang_thai = 'hoat_dong'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $ma_so_sinh_vien);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($mat_khau, $user['mat_khau'])) {
            $_SESSION['ma_nguoi_dung'] = $user['ma_nguoi_dung'];
            $_SESSION['ho_ten'] = $user['ho_ten'];
            $_SESSION['vai_tro'] = $user['vai_tro'];

            if ($user['vai_tro'] === 'quan_tri_vien') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }

            exit();
        } else {
            $loi = "Mã số sinh viên hoặc mật khẩu không đúng.";
        }
    } else {
        $loi = "Mã số sinh viên hoặc mật khẩu không đúng.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - CTU Learning Resources</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">

    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-brand">

                <img src="assets/images/logo-ctu.png"
                    class="login-ctu-logo"
                    alt="CTU Logo">

                <h1 class="login-title">
                    <span class="ctu-text">CTU</span>
                    <span class="system-text">Learning Resources</span>
                </h1>

                <div class="login-subtitle">
                    Hệ thống học liệu số
                </div>

            </div>

            <?php if ($loi != ""): ?>
                <div class="login-error">
                    <?php echo htmlspecialchars($loi); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Mã số sinh viên</label>
                    <input type="text" name="ma_so_sinh_vien" required>
                </div>

                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="mat_khau" required>
                </div>

                <button type="submit" class="login-submit">Đăng nhập</button>
            </form>

            <div class="login-note">
                Tài khoản được cấp cho sinh viên thuộc Đại học Cần Thơ.
            </div>
        </div>
    </div>

</body>

</html>