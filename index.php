<?php
require_once __DIR__ . '/config/db.php';

$error = '';
$success = '';

if (isset($_GET['added'])) {
    $success = 'Thêm sinh viên thành công!';
} elseif (isset($_GET['updated'])) {
    $success = 'Cập nhật sinh viên thành công!';
} elseif (isset($_GET['deleted'])) {
    $success = 'Xóa sinh viên thành công!';
}

if (isset($_GET['not_found'])) {
    $error = 'Không tìm thấy sinh viên.';
}

$formValues = [
    'ma_sv' => '',
    'ho_ten' => '',
    'email' => '',
    'lop' => '',
    'ngay_sinh' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['them_sv'])) {
    $success = '';
    $formValues = [
        'ma_sv' => trim((string)($_POST['ma_sv'] ?? '')),
        'ho_ten' => trim((string)($_POST['ho_ten'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'lop' => trim((string)($_POST['lop'] ?? '')),
        'ngay_sinh' => trim((string)($_POST['ngay_sinh'] ?? '')),
    ];

    if (
        $formValues['ma_sv'] === '' ||
        $formValues['ho_ten'] === '' ||
        $formValues['email'] === '' ||
        $formValues['lop'] === '' ||
        $formValues['ngay_sinh'] === ''
    ) {
        $error = 'Vui lòng điền đầy đủ thông tin.';
    } elseif (mb_strlen($formValues['ma_sv'], 'UTF-8') > 20) {
        $error = 'Mã sinh viên không được vượt quá 20 ký tự.';
    } elseif (mb_strlen($formValues['ho_ten'], 'UTF-8') > 100) {
        $error = 'Họ tên không được vượt quá 100 ký tự.';
    } elseif (mb_strlen($formValues['email'], 'UTF-8') > 100) {
        $error = 'Email không được vượt quá 100 ký tự.';
    } elseif (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không đúng định dạng.';
    } elseif (mb_strlen($formValues['lop'], 'UTF-8') > 50) {
        $error = 'Lớp không được vượt quá 50 ký tự.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $formValues['ngay_sinh']);
        if (!$date || $date->format('Y-m-d') !== $formValues['ngay_sinh'] || (int)$date->format('Y') < 1900) {
            $error = 'Ngày sinh không hợp lệ.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO sinh_vien (ma_sv, ho_ten, email, lop, ngay_sinh) VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $formValues['ma_sv'],
                    $formValues['ho_ten'],
                    $formValues['email'],
                    $formValues['lop'],
                    $formValues['ngay_sinh'],
                ]);
                header('Location: index.php?added=1');
                exit();
            } catch (PDOException $e) {
                if ((string)$e->getCode() === '23000') {
                    $error = 'Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.';
                } else {
                    $error = 'Lỗi khi thêm sinh viên: ' . $e->getMessage();
                }
            }
        }
    }
}

if (isset($_GET['xoa']) && isset($_GET['ma_sv'])) {
    $maSvToDelete = trim((string)$_GET['ma_sv']);
    if ($maSvToDelete === '') {
        header('Location: index.php?not_found=1');
        exit();
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM sinh_vien WHERE ma_sv = ?');
        $stmt->execute([$maSvToDelete]);

        if ($stmt->rowCount() > 0) {
            header('Location: index.php?deleted=1');
        } else {
            header('Location: index.php?not_found=1');
        }
        exit();
    } catch (PDOException $e) {
        $error = 'Lỗi khi xóa sinh viên: ' . $e->getMessage();
    }
}

$keyword = trim((string)($_GET['tim_kiem'] ?? ''));
if ($keyword !== '') {
    $escapedKeyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword);
    $likeParam = "%{$escapedKeyword}%";
    $stmt = $pdo->prepare(
        "SELECT * FROM sinh_vien WHERE ma_sv LIKE ? ESCAPE '!' OR ho_ten LIKE ? ESCAPE '!' ORDER BY id ASC"
    );
    $stmt->execute([$likeParam, $likeParam]);
} else {
    $stmt = $pdo->query('SELECT * FROM sinh_vien ORDER BY id ASC');
}
$danhSach = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Hệ thống quản lý sinh viên</h1>

        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Thêm sinh viên mới</div>
            <div class="card-body">
                <form action="index.php" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="ma_sv">Mã sinh viên <span class="required">*</span></label>
                            <input type="text" id="ma_sv" name="ma_sv" required maxlength="20" placeholder="VD: 24A1001D0001" value="<?= htmlspecialchars($formValues['ma_sv'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-group">
                            <label for="ho_ten">Họ tên <span class="required">*</span></label>
                            <input type="text" id="ho_ten" name="ho_ten" required maxlength="100" placeholder="VD: Nguyễn Văn An" value="<?= htmlspecialchars($formValues['ho_ten'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" required maxlength="100" placeholder="VD: an.nv@example.com" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-group">
                            <label for="lop">Lớp <span class="required">*</span></label>
                            <input type="text" id="lop" name="lop" required maxlength="50" placeholder="VD: CNTT-K24A" value="<?= htmlspecialchars($formValues['lop'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-group">
                            <label for="ngay_sinh">Ngày sinh <span class="required">*</span></label>
                            <input type="date" id="ngay_sinh" name="ngay_sinh" required value="<?= htmlspecialchars($formValues['ngay_sinh'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-submit">
                            <button type="submit" name="them_sv" value="1" class="btn btn-submit">Thêm sinh viên</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="toolbar">
                <h2>Danh sách sinh viên</h2>
                <form class="search-form" action="index.php" method="GET">
                    <input type="text" name="tim_kiem" placeholder="Nhập mã SV hoặc họ tên" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-search">Tìm kiếm</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="index.php" class="btn btn-cancel">Đặt lại</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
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
                        <?php if (count($danhSach) > 0): ?>
                            <?php foreach ($danhSach as $sv): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$sv['ma_sv'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv['ho_ten'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$sv['lop'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)($sv['ngay_sinh'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn btn-edit" href="sua.php?ma_sv=<?= urlencode((string)$sv['ma_sv']) ?>">Sửa</a>
                                            <a class="btn btn-delete" href="index.php?xoa=1&ma_sv=<?= urlencode((string)$sv['ma_sv']) ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?')">Xóa</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-row">Không tìm thấy sinh viên nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
