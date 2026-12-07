<?php

/**
 * Returns form field definitions aligned with the sinh_vien table schema.
 *
 * @return array<string, array<string, mixed>>
 */
function get_student_form_fields(): array
{
    return [
        'ma_sv' => [
            'label' => 'Mã sinh viên',
            'type' => 'text',
            'maxlength' => 20,
            'placeholder' => 'VD: 24A1001D0001',
        ],
        'ho_ten' => [
            'label' => 'Họ tên',
            'type' => 'text',
            'maxlength' => 100,
            'placeholder' => 'VD: Nguyễn Văn An',
        ],
        'email' => [
            'label' => 'Email',
            'type' => 'email',
            'maxlength' => 100,
            'placeholder' => 'VD: an.nv@example.com',
        ],
        'lop' => [
            'label' => 'Lớp',
            'type' => 'text',
            'maxlength' => 50,
            'placeholder' => 'VD: CNTT-K24A',
        ],
        'ngay_sinh' => [
            'label' => 'Ngày sinh',
            'type' => 'date',
        ],
    ];
}

/**
 * Validates and normalizes student input from $_POST.
 *
 * @param array<string, mixed> $input
 * @return array{data: array<string, string>, error: string}
 */
function validate_student_input(array $input): array
{
    $data = [
        'ma_sv' => trim((string)($input['ma_sv'] ?? '')),
        'ho_ten' => trim((string)($input['ho_ten'] ?? '')),
        'email' => trim((string)($input['email'] ?? '')),
        'lop' => trim((string)($input['lop'] ?? '')),
        'ngay_sinh' => trim((string)($input['ngay_sinh'] ?? '')),
    ];

    if (
        $data['ma_sv'] === '' ||
        $data['ho_ten'] === '' ||
        $data['email'] === '' ||
        $data['lop'] === '' ||
        $data['ngay_sinh'] === ''
    ) {
        return ['data' => $data, 'error' => 'Vui lòng điền đầy đủ thông tin.'];
    }

    if (mb_strlen($data['ma_sv'], 'UTF-8') > 20) {
        return ['data' => $data, 'error' => 'Mã sinh viên không được vượt quá 20 ký tự.'];
    }

    if (mb_strlen($data['ho_ten'], 'UTF-8') > 100) {
        return ['data' => $data, 'error' => 'Họ tên không được vượt quá 100 ký tự.'];
    }

    if (mb_strlen($data['email'], 'UTF-8') > 100) {
        return ['data' => $data, 'error' => 'Email không được vượt quá 100 ký tự.'];
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return ['data' => $data, 'error' => 'Email không đúng định dạng.'];
    }

    if (mb_strlen($data['lop'], 'UTF-8') > 50) {
        return ['data' => $data, 'error' => 'Lớp không được vượt quá 50 ký tự.'];
    }

    $date = DateTime::createFromFormat('Y-m-d', $data['ngay_sinh']);
    if (!$date || $date->format('Y-m-d') !== $data['ngay_sinh'] || (int)$date->format('Y') < 1900) {
        return ['data' => $data, 'error' => 'Ngày sinh không hợp lệ.'];
    }

    return ['data' => $data, 'error' => ''];
}

/**
 * Formats PDOException messages for student insert/update queries.
 */
function format_pdo_student_error(PDOException $e, string $action): string
{
    if ((string)$e->getCode() === '23000') {
        return 'Mã sinh viên đã tồn tại. Vui lòng sử dụng mã khác.';
    }

    return "Lỗi khi {$action}: " . $e->getMessage();
}

/**
 * Renders the shared student form inputs inside a .form-grid container.
 *
 * @param array<string, mixed> $values
 */
function render_student_form_fields(array $values): void
{
    foreach (get_student_form_fields() as $name => $field) {
        $label = htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8');
        $type = htmlspecialchars($field['type'], ENT_QUOTES, 'UTF-8');
        $value = htmlspecialchars((string)($values[$name] ?? ''), ENT_QUOTES, 'UTF-8');
        $maxLengthAttr = isset($field['maxlength']) ? ' maxlength="' . (int)$field['maxlength'] . '"' : '';
        $placeholderAttr = isset($field['placeholder'])
            ? ' placeholder="' . htmlspecialchars($field['placeholder'], ENT_QUOTES, 'UTF-8') . '"'
            : '';

        echo '<div class="form-group">' . "\n";
        echo '    <label for="' . $name . '">' . $label . ' <span class="required">*</span></label>' . "\n";
        echo '    <input type="' . $type . '" id="' . $name . '" name="' . $name . '" required' . $maxLengthAttr . $placeholderAttr . ' value="' . $value . '">' . "\n";
        echo '</div>' . "\n";
    }
}
