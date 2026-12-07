<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/student_helpers.php';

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

    $validation = validate_student_input($_POST);
    $formValues = $validation['data'];

    if ($validation['error'] !== '') {
        $error = $validation['error'];
    } else {
        try {
            $stmt = $pdo->prepare(
                'UPDATE sinh_vien SET ma_sv = ?, ho_ten = ?, email = ?, lop = ?, ngay_sinh = ? WHERE id = ?'
            );
            $stmt->execute([
                $formValues['ma_sv'],
                $formValues['ho_ten'],
                $formValues['email'],
                $formValues['lop'],
                $formValues['ngay_sinh'],
                $studentId,
            ]);
            header('Location: index.php?updated=1');
            exit();
        } catch (PDOException $e) {
            $error = format_pdo_student_error($e, 'cập nhật sinh viên');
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
                <form action="sua.php?ma_sv=<?= urlencode($originalMaSv) ?>" method="POST">
                    <input type="hidden" name="id" value="<?= (int)$studentId ?>">
                    <input type="hidden" name="ma_sv_goc" value="<?= htmlspecialchars($originalMaSv, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="form-grid">
                        <?php render_student_form_fields($formValues); ?>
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
