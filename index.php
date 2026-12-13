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
        $date = DateTime::createFromFormat('!Y-m-d', $formValues['ngay_sinh']);
        $today = new DateTime('today');
        if (!$date || $date->format('Y-m-d') !== $formValues['ngay_sinh'] || (int)$date->format('Y') < 1900 || $date > $today || (int)$today->diff($date)->y < 18) {
            $error = 'Ngày sinh không hợp lệ.';
        } else {
            try {
                // $stmt = $pdo->prepare(
                //     'INSERT INTO sinh_vien (ma_sv, ho_ten, email, lop, ngay_sinh) VALUES (?, ?, ?, ?, ?)'
                // );
                // $stmt->execute([
                //     $formValues['ma_sv'],
                //     $formValues['ho_ten'],
                //     $formValues['email'],
                //     $formValues['lop'],
                //     $formValues['ngay_sinh'],
                // ]);
                // header('Location: index.php?added=1');
                // exit();
                $checkStmt = $pdo->prepare(
                    "SELECT ma_sv, email FROM sinh_vien WHERE ma_sv = ? OR email = ? LIMIT 1"
                );
                $checkStmt->execute([$formValues['ma_sv'], $formValues['email']]);
                $existingStudent = $checkStmt->fetch();
                if($existingStudent) {
                    if ($existingStudent['ma_sv'] === $formValues['ma_sv']) {
                        $error = 'Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.';
                    } elseif ($existingStudent['email'] === $formValues['email']) {
                        $error = 'Email đã tồn tại. Vui lòng sử dụng email khác.';
                    }
                } else {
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
                }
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['xoa_sv'])) {
    $maSvToDelete = trim((string)($_POST['ma_sv'] ?? ''));
    if ($maSvToDelete === '') {
        header('Location: index.php?not_found=1');
        exit();
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM sinh_vien WHERE ma_sv = ?');
        $stmt->execute([$maSvToDelete]);

        if ($stmt->rowCount() > 0) {
            $redirectParams = ['deleted' => 1];
            $returnPage = max(1, (int)($_POST['page'] ?? 1));
            if ($returnPage > 1) {
                $redirectParams['page'] = $returnPage;
            }
            $returnKeyword = trim((string)($_POST['tim_kiem'] ?? ''));
            if ($returnKeyword !== '') {
                $redirectParams['tim_kiem'] = $returnKeyword;
            }
            header('Location: index.php?' . http_build_query($redirectParams));
        } else {
            header('Location: index.php?not_found=1');
        }
        exit();
    } catch (PDOException $e) {
        $error = 'Lỗi khi xóa sinh viên: ' . $e->getMessage();
    }
}

$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$keyword = trim((string)($_GET['tim_kiem'] ?? ''));

$whereSql = '';
$searchParams = [];
if ($keyword !== '') {
    $escapedKeyword = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword);
    $likeParam = "%{$escapedKeyword}%";
    $whereSql = " WHERE ma_sv LIKE ? ESCAPE '!' OR ho_ten LIKE ? ESCAPE '!'";
    $searchParams = [$likeParam, $likeParam];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM sinh_vien{$whereSql}");
$countStmt->execute($searchParams);
$totalRecords = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare("SELECT * FROM sinh_vien{$whereSql} ORDER BY ma_sv ASC LIMIT ? OFFSET ?");
$paramIndex = 1;
foreach ($searchParams as $param) {
    $stmt->bindValue($paramIndex++, $param, PDO::PARAM_STR);
}
$stmt->bindValue($paramIndex++, $limit, PDO::PARAM_INT);
$stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
$stmt->execute();
$danhSach = $stmt->fetchAll();

$buildPageUrl = static function (int $targetPage) use ($keyword): string {
    $params = ['page' => $targetPage];
    if ($keyword !== '') {
        $params['tim_kiem'] = $keyword;
    }
    return 'index.php?' . http_build_query($params);
};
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
                            <input type="date" id="ngay_sinh" name="ngay_sinh" required min="1900-01-01" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($formValues['ngay_sinh'], ENT_QUOTES, 'UTF-8') ?>">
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
                                            <form class="delete-form" action="index.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?')">
                                                <input type="hidden" name="ma_sv" value="<?= htmlspecialchars((string)$sv['ma_sv'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="page" value="<?= $page ?>">
                                                <?php if ($keyword !== ''): ?>
                                                    <input type="hidden" name="tim_kiem" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                                                <?php endif; ?>
                                                <button type="submit" name="xoa_sv" value="1" class="btn btn-delete">Xóa</button>
                                            </form>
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

            <?php if ($totalRecords > 0): ?>
                <div class="pagination-bar">
                    <nav class="pagination" aria-label="Phân trang danh sách sinh viên">
                        <?php if ($page > 1): ?>
                            <a class="page-link" aria-label="Trang trước" href="<?= htmlspecialchars($buildPageUrl($page - 1), ENT_QUOTES, 'UTF-8') ?>">&lsaquo;</a>
                        <?php else: ?>
                            <span class="page-link disabled" aria-disabled="true">&lsaquo;</span>
                        <?php endif; ?>

                        <a class="page-link <?= $page === 1 ? 'active' : '' ?>" href="<?= htmlspecialchars($buildPageUrl(1), ENT_QUOTES, 'UTF-8') ?>">1</a>

                        <?php if ($totalPages > 1): ?>
                            <?php
                            $startPage = max(2, $page - 2);
                            $endPage = min($totalPages - 1, $page + 2);
                            ?>

                            <?php if ($startPage > 2): ?>
                                <span class="page-ellipsis">...</span>
                            <?php endif; ?>

                            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <a class="page-link <?= $i === $page ? 'active' : '' ?>" href="<?= htmlspecialchars($buildPageUrl($i), ENT_QUOTES, 'UTF-8') ?>"><?= number_format($i, 0, ',', '.') ?></a>
                            <?php endfor; ?>

                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="page-ellipsis">...</span>
                            <?php endif; ?>

                            <a class="page-link <?= $page === $totalPages ? 'active' : '' ?>" href="<?= htmlspecialchars($buildPageUrl($totalPages), ENT_QUOTES, 'UTF-8') ?>"><?= number_format($totalPages, 0, ',', '.') ?></a>
                        <?php endif; ?>

                        <?php if ($page < $totalPages): ?>
                            <a class="page-link" aria-label="Trang sau" href="<?= htmlspecialchars($buildPageUrl($page + 1), ENT_QUOTES, 'UTF-8') ?>">&rsaquo;</a>
                        <?php else: ?>
                            <span class="page-link disabled" aria-disabled="true">&rsaquo;</span>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
