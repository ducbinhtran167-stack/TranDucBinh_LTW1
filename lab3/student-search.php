<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyen Van A", "Nam", 2000, 8.5, 7.0, 9.0, "CNTT1"),
    new Student("SV002", "Tran Thi B", "Nữ", 2001, 9.0, 8.5, 7.5, "CNTT1"),
    new Student("SV003", "Le Van C", "Nam", 1999, 7.0, 6.5, 8.0, "CNTT2"),
    new Student("SV004", "Pham Thi D", "Nữ", 2002, 8.0, 9.0, 7.5, "CNTT2"),
    new Student("SV005", "Hoang Van E", "Nam", 2000, 6.5, 7.0, 8.5, "CNTT3"),
    new Student("SV006", "Nguyen Thi F", "Nữ", 2001, 9.5, 8.0, 7.0, "CNTT3"),
    new Student("SV007", "Tran Van G", "Nam", 1998, 7.5, 6.0, 8.5, "CNTT4"),
    new Student("SV008", "Le Thi H", "Nữ", 2002, 8.5, 9.0, 7.5, "CNTT4"),
    new Student("SV009", "Pham Van I", "Nam", 2000, 6.0, 7.5, 8.0, "CNTT1"),
    new Student("SV010", "Hoang Thi J", "Nữ", 2001, 9.0, 8.5, 7.0, "CNTT2")
];

$validGenders = ["Nam", "Nữ", "Khác"];
$validClasses = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];
$errors = [];
$results = [];

$keywordInput = $_GET['keyword'] ?? '';
$genderInput = $_GET['gender'] ?? '';
$classInput = $_GET['mclass'] ?? '';

if (!is_string($keywordInput)) {
    $errors[] = "Từ khóa họ tên không hợp lệ.";
    $keyword = '';
} else {
    $keyword = trim($keywordInput);
}

if (!is_string($genderInput)) {
    $errors[] = "Giá trị giới tính không hợp lệ.";
    $gender = '';
} else {
    $gender = $genderInput;
}

if (!is_string($classInput)) {
    $errors[] = "Giá trị lớp học không hợp lệ.";
    $mclass = '';
} else {
    $mclass = $classInput;
}

if (mb_strlen($keyword) > 50) {
    $errors[] = "Từ khóa họ tên không được vượt quá 50 ký tự.";
}

if ($gender !== '' && !in_array($gender, $validGenders, true)) {
    $errors[] = "Giá trị giới tính không hợp lệ.";
}

if ($mclass !== '' && !in_array($mclass, $validClasses, true)) {
    $errors[] = "Giá trị lớp học không hợp lệ.";
}

if (count($errors) === 0) {
    foreach ($students as $student) {
        $matchName = ($keyword === '') || (mb_stripos($student->fullName, $keyword) !== false);
        $matchGender = ($gender === '') || ($student->gender === $gender);
        $matchClass = ($mclass === '') || ($student->class === $mclass);

        if ($matchName && $matchGender && $matchClass) {
            $results[] = $student;
        }
    }
}
?>
<main class="container my-5">
    <section class="content-box mb-4">
        <h3 class="mb-4 text-primary">Tìm kiếm thông tin sinh viên</h3>
        <form action="student-search.php" method="get" class="row g-3">
            <div class="col-md-5">
                <label for="keyword" class="form-label fw-bold">Họ và tên</label>
                <input
                    type="text"
                    class="form-control"
                    id="keyword"
                    name="keyword"
                    placeholder="Nhập họ tên sinh viên..."
                    value="<?= htmlspecialchars($keyword) ?>"
                >
            </div>

            <div class="col-md-3">
                <label for="mclass" class="form-label fw-bold">Lớp</label>
                <select class="form-select" id="mclass" name="mclass">
                    <option value="">-- Tất cả lớp --</option>
                    <?php foreach ($validClasses as $cls): ?>
                        <option value="<?= $cls ?>" <?= ($mclass === $cls) ? 'selected' : '' ?>>
                            <?= $cls ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold d-block">Giới tính</label>
                <div class="pt-1">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="gender_all" value="" <?= ($gender === '') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender_all">Tất cả</label>
                    </div>
                    <?php foreach ($validGenders as $index => $g): ?>
                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="gender"
                                id="gender_<?= $index ?>"
                                value="<?= $g ?>"
                                <?= ($gender === $g) ? 'checked' : '' ?>
                            >
                            <label class="form-check-label" for="gender_<?= $index ?>"><?= $g ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-secondary">Làm mới</a>
            </div>
        </form>
    </section>

    <section class="content-box">
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger mb-0">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Kết quả tìm kiếm</h4>
                <span class="badge bg-info text-dark fs-6">
                    Tìm thấy <?= count($results) ?> sinh viên
                </span>
            </div>
            <?php if (count($results) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Mã SV</th>
                                <th>Họ tên</th>
                                <th>Giới tính</th>
                                <th class="text-center">Năm sinh</th>
                                <th class="text-center">HTML</th>
                                <th class="text-center">CSS</th>
                                <th class="text-center">PHP</th>
                                <th class="text-center">Tổng điểm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($results as $student) {
                                $student->showInfo();
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">
                    Không tìm thấy sinh viên nào phù hợp với điều kiện tìm kiếm.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>