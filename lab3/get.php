<?php 
require __DIR__ . "/includes/header.php";
$genderText = "Khác";
if ((isset($_GET['fullname']))) {
    $fullname = $_GET['fullname'] ?? "";
    $age = $_GET['age'] ?? "";
    $email = $_GET['email'] ?? "";
    $gender = $_GET['gender'] ?? "";
    $mclass = $_GET['mclass'] ?? "";
    $genderText =($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}
?>
<?php if (isset($_GET['fullname'])) : ?>
    <div class="container my-5">
       <div class="card-header bg-primary text-white">
            <h3 class="card-title">thong tin da nhap</h3>
        </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Họ và tên</th>
                <td><?php echo htmlspecialchars($fullname); ?></td>
            </tr>
            <tr>
                <th>Tuổi</th>
                <td><?php echo htmlspecialchars($age); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <th>Giới tính</th>
                <td><?php echo htmlspecialchars($genderText); ?></td>
            </tr>
        </table>
    </div>
    </div>
</section>
        <?php endif; ?>
<section class="container my-5">
    <h2>Thông tin sinh viên</h2>
    <form action="get.php" method="get">
        <div class="mb-3">
            <label for="fullname" class="form-label">Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên">
        </div>
        <div class="mb-3">
            <label for="age" class="form-label">Tuổi</label>
            <input type="number" class="form-control" id="age" name="age" placeholder="Nhập tuổi">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email">
        </div>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Gửi</button>
        <button type="reset" class="btn btn-secondary ms-2">Nhập lại  
        </button>
    </div>
    </form>
    <div class="mb-3 mt-3">
        <label for="">Gioi tính</label>
        <div class="form-check inline">
            <input type="radio" class="form-check-input" name="gender" id="male" value="male">
            <label class="form-check-label" for="male">
                Nam
            </label>
        </div>
        <div class="form-check inline">
            <input type="radio" class="form-check-input" name="gender" id="female" value="female">
            <label class="form-check-label" for="female">
                Nữ
            </label>
        <div class="form-check inline">
            <input type="radio" class="form-check-input" name="gender" id="other" value="other">
            <label class="form-check-label" for="other">
                Khác
            </label>
        </div>
    </div>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>