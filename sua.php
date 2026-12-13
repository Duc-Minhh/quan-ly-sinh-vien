<?php
require_once __DIR__ . '/config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $originalMaSv = trim((string)($_POST['ma_sv_goc'] ?? ''));

    if (!$studentId) {
        header('Location: index.php?not_found=1');
        exit();
    }

    $checkStmt = $pdo->prepare('SELECT id, ma_sv FROM sinh_vien WHERE id = ?');
    $checkStmt->execute([$studentId]);
    $existingStudent = $checkStmt->fetch();

    if (!$existingStudent) {
        header('Location: index.php?not_found=1');
        exit();
    }

    if ($originalMaSv === '') {
        $originalMaSv = (string)$existingStudent['ma_sv'];
    }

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
        $date = DateTime::createFromFormat('!Y-m-d', $formValues['ngay_sinh']);
        $today = new DateTime('today');
        if (!$date || $date->format('Y-m-d') !== $formValues['ngay_sinh'] || (int)$date->format('Y') < 1900 || $date > $today || (int)$today->diff($date)->y < 18) {
            $error = 'Ngày sinh không hợp lệ.';
        } else {
            try {
                $checkStmt = $pdo->prepare(
                    "SELECT ma_sv, email FROM sinh_vien WHERE (ma_sv = ? OR email = ?) AND id != ? LIMIT 1"
                );
                $checkStmt->execute([$formValues['ma_sv'], $formValues['email'], $studentId]);
                $existingStudent = $checkStmt->fetch();
                if($existingStudent) {
                    if ($existingStudent['ma_sv'] === $formValues['ma_sv']) {
                        $error = 'Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.';
                    } elseif ($existingStudent['email'] === $formValues['email']) {
                        $error = 'Email đã tồn tại. Vui lòng sử dụng email khác.';
                    }
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE sinh_vien SET ma_sv = ?, ho_ten = ?, email = ?, lop = ?, ngay_sinh = ? WHERE id = ?'
                    );
                    $stmt->execute([
                        $formValues['ma_sv'],
                        $formValues['ho_ten'],
                        $formValues['email'],
                        $formValues['lop'],
                        $formValues['ngay_sinh'],
                        $studentId
                    ]);
                    header('Location: index.php?updated=1');
                    exit();
                }
            } catch (PDOException $e) {
                if ((string)$e->getCode() === '23000') {
                    $error = 'Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.';
                } else {
                    $error = 'Lỗi khi cập nhật sinh viên: ' . $e->getMessage();
                }
            }
        }
    }
} else {
    $maSvParam = trim((string)($_GET['ma_sv'] ?? ''));
    if ($maSvParam === '') {
        header('Location: index.php?not_found=1');
        exit();
    }

    $stmt = $pdo->prepare('SELECT * FROM sinh_vien WHERE ma_sv = ?');
    $stmt->execute([$maSvParam]);
    $student = $stmt->fetch();

    if (!$student) {
        header('Location: index.php?not_found=1');
        exit();
    }

    $studentId = (int)$student['id'];
    $originalMaSv = (string)$student['ma_sv'];
    $formValues = [
        'ma_sv' => (string)$student['ma_sv'],
        'ho_ten' => (string)$student['ho_ten'],
        'email' => (string)$student['email'],
        'lop' => (string)$student['lop'],
        'ngay_sinh' => (string)($student['ngay_sinh'] ?? ''),
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa thông tin sinh viên</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Hệ thống quản lý sinh viên</h1>

        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Cập nhật thông tin sinh viên (<?= htmlspecialchars($originalMaSv, ENT_QUOTES, 'UTF-8') ?>)</div>
            <div class="card-body">
                <form action="sua.php" method="POST">
                    <input type="hidden" name="id" value="<?= (int)$studentId ?>">
                    <input type="hidden" name="ma_sv_goc" value="<?= htmlspecialchars($originalMaSv, ENT_QUOTES, 'UTF-8') ?>">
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
                            <input type="date" id="ngay_sinh" name="ngay_sinh" required min="1900-01-01" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($formValues['ngay_sinh'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="form-submit">
                            <a href="index.php" class="btn btn-cancel">Quay lại</a>
                            <button type="submit" name="cap_nhat" value="1" class="btn btn-submit">Cập nhật</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
