<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";
$students = [
    new Student("SV001", "Nguyen Van A", "Nam", 2000, 8.5, 7.0, 9.0),
    new Student("SV002", "Tran Thi B", "Nữ", 2001, 9.0, 8.5, 7.5),
    new Student("SV003", "Le Van C", "Nam", 1999, 7.0, 6.5, 8.0),
    new Student("SV004", "Pham Thi D", "Nữ", 2002, 8.0, 9.0, 7.5),
    new Student("SV005", "Hoang Van E", "Nam", 2000, 6.5, 7.0, 8.5),
];
?>

<main class="container my-5">
    <section class="content-box mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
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
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>