<?php
require_once __DIR__ . "/dao/StudentDAO.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$id = (int)$_GET["id"];
$existingStudent = $studentDAO->getById($id);

if ($existingStudent === null) {
    header("Location: student_index.php");
    exit;
}

$errors = [];
$studentCode = $existingStudent->studentCode;
$fullName = $existingStudent->fullName;
$phone = $existingStudent->phone ?? "";
$gender = $existingStudent->gender;
$validGenders = ["Nam", "Nữ"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";

    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif ($studentDAO->existsByCode($studentCode, $id)) {
        $errors[] = "Mã sinh viên đã thuộc về sinh viên khác.";
    }

    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullName) < 3) {
        $errors[] = "Họ và tên phải có ít nhất 3 ký tự.";
    }

    if ($phone !== "" && !preg_match('/^[0-9]{9,15}$/', $phone)) {
        $errors[] = "Số điện thoại chỉ gồm chữ số (từ 9 đến 15 số).";
    }

    if (!in_array($gender, $validGenders, true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (count($errors) === 0) {
        $updatedStudent = new Student(
            $studentCode,
            $fullName,
            $phone !== "" ? $phone : null,
            $gender
        );
        $updatedStudent->id = $id;

        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errors[] = "Cập nhật thông tin sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5" style="max-width: 600px;">
    <h2 class="mb-4">Cập nhật thông tin sinh viên</h2>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($studentCode) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($fullName) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <?php foreach ($validGenders as $g): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="gender_<?= $g ?>" value="<?= $g ?>" <?= ($gender === $g) ? "checked" : "" ?>>
                    <label class="form-check-label" for="gender_<?= $g ?>"><?= $g ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>