<?php
require __DIR__ . "/includes/header.php";

$errors = [];
$fullname = '';
$age = '';
$email = '';
$gender = '';
$genderText = 'Khác';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = $_POST['age'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';

    if ($fullname === '') {
        $errors[] = 'Họ và tên không được để trống.';
    } elseif (strlen($fullname) < 5) {
        $errors[] = 'Họ và tên phải có ít nhất 5 ký tự.';
    }

    if ($email === '') {
        $errors[] = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if ($age === '') {
        $errors[] = 'Tuổi không được để trống.';
    } elseif (filter_var($age, FILTER_VALIDATE_INT) === false || (int) $age < 1) {
        $errors[] = 'Tuổi phải là số nguyên dương.';
    }

    $genderText = ($gender === 'male') ? 'Nam' : (($gender === 'female') ? 'Nữ' : 'Khác');
}
?>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errors) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error) : ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
    <div class="container my-5">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title">Thông tin đã nhập</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Họ và tên</th>
                    <td><?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Tuổi</th>
                    <td><?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Giới tính</th>
                    <td><?= htmlspecialchars($genderText, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            </table>
        </div>
    </div>
<?php endif; ?>

<section class="container my-5">
    <h2>Thông tin sinh viên</h2>
    <form action="from-post.php" method="post">
        <div class="mb-3">
            <label for="fullname" class="form-label">Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên" value="<?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="mb-3">
            <label for="age" class="form-label">Tuổi</label>
            <input type="number" class="form-control" id="age" name="age" placeholder="Nhập tuổi" value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="mb-3 mt-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input type="radio" class="form-check-input" name="gender" id="male" value="male" <?= $gender === 'male' ? 'checked' : ''; ?>>
                <label class="form-check-label" for="male">Nam</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input" name="gender" id="female" value="female" <?= $gender === 'female' ? 'checked' : ''; ?>>
                <label class="form-check-label" for="female">Nữ</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input" name="gender" id="other" value="other" <?= $gender === 'other' ? 'checked' : ''; ?>>
                <label class="form-check-label" for="other">Khác</label>
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Gửi</button>
            <button type="reset" class="btn btn-secondary ms-2">Nhập lại</button>
        </div>
    </form>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>