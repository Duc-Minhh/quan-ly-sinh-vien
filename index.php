<?php
require_once 'config/db.php';

$error="";
$success=isset($_GET["added"]) ? "Thêm sinh viên thành công!" : "";
if(isset($_GET["updated"])){
    $success="Cập nhật sinh viên thành công!";
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["them_sv"])){
    $ma_sv = trim($_POST["ma_sv"] ?? '');
    $ho_ten = trim($_POST["ho_ten"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $lop = trim($_POST["lop"] ?? '');
    $ngay_sinh = $_POST["ngay_sinh"] ?: null;

    if($ma_sv == '' || $ho_ten == '' || $email == '' || $lop == ''){
        $error = "Vui lòng điền đầy đủ thông tin.";
    }
    else{
        try {
            $stmt = $pdo->prepare("INSERT INTO sinh_vien (ma_sv, ho_ten, email, lop, ngay_sinh) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$ma_sv, $ho_ten, $email, $lop, $ngay_sinh]);
            header("Location: index.php?added=1");
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Mã lỗi cho vi phạm ràng buộc UNIQUE
                $error = "Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.";
            } else {
                $error = "Lỗi khi thêm sinh viên: " . $e->getMessage();
            }
        }
    }
}

if(isset($_GET["xoa"]) && isset($_GET["ma_sv"])) {
    $ma_sv = $_GET["ma_sv"];
    try {
        $stmt = $pdo->prepare("DELETE FROM sinh_vien WHERE ma_sv = ?");
        $stmt->execute([$ma_sv]);
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        $error = "Lỗi khi xóa sinh viên: " . $e->getMessage();
    }
}

$keyword = trim($_GET["tim_kiem"] ?? '');
if($keyword != '') {
    $stmt = $pdo->prepare("SELECT * FROM sinh_vien WHERE ma_sv LIKE ? OR ho_ten LIKE ?");
    $stmt->execute(["%$keyword%", "%$keyword%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM sinh_vien");
}
$danh_sach = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Hệ thống quản lý sinh viên</h1>

        <?php if($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Thêm sinh viên mới</div>
            <div class="card-body">
                <form action="index.php" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Mã sính viên <span style="color:red">*</span></label>
                            <input type="text" name="ma_sv" required value="<?= htmlspecialchars($_POST['ma_sv'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Họ tên <span style="color:red">*</span></label>
                            <input type="text" name="ho_ten" required value="<?= htmlspecialchars($_POST['ho_ten'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Email <span style="color:red">*</span></label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Lớp <span style="color:red">*</span></label>
                            <input type="text" name="lop" required value="<?= htmlspecialchars($_POST['lop'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Ngày sinh <span style="color:red">*</span></label>
                            <input type="date" name="ngay_sinh" required value="<?= htmlspecialchars($_POST['ngay_sinh'] ?? '') ?>">
                        </div>
                        <div class="form-submit">
                            <input type="submit" name="them_sv" value="Thêm sinh viên" class="btn btn-submit">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="toolbar">
                <h2>Danh sách sinh viên</h2>
                <form class="search-form" action="index.php" method="get">
                    <input type="text" name="tim_kiem" placeholder="Nhập mã sv hoặc họ tên" value="<?= htmlspecialchars($_GET['tim_kiem'] ?? '') ?>">
                    <button type="submit">Tìm kiếm</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Mã sinh viên</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Lớp</th>
                        <th>Ngày sinh</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($danh_sach) > 0): ?>
                        <?php foreach ($danh_sach as $sv): ?>
                            <tr>
                                <td><?= htmlspecialchars($sv['ma_sv']) ?></td>
                                <td><?= htmlspecialchars($sv['ho_ten']) ?></td>
                                <td><?= htmlspecialchars($sv['email']) ?></td>
                                <td><?= htmlspecialchars($sv['lop']) ?></td>
                                <td><?= htmlspecialchars($sv['ngay_sinh']) ?></td>
                                <td>
                                    <a href="sua.php?ma_sv=<?= urlencode($sv['ma_sv']) ?>">Sửa</a> | 
                                    <a href="index.php?xoa=1&ma_sv=<?= urlencode($sv['ma_sv']) ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Không tìm thấy sinh viên nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>