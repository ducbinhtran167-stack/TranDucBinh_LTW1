<?php
    $menus = ["Trang chủ", "Tin tức", "Liên hệ", "Giới thiệu"];
    $subjects = ["HTML", "CSS", "Javascript", "PHP", "MySQL"];
    $students = [
        [
            "id" => "SV001",
            "name" => "Nguyễn Văn An",
            "gender" => "Nam",
            "class" => "CNTT1"
        ],
        [
            "id" => "SV002",
            "name" => "Trần Thị Bình",
            "gender" => "Nữ",
            "class" => "CNTT2"
        ],
        [
            "id" => "SV003",
            "name" => "Lê Văn Cường",
            "gender" => "Nam",
            "class" => "CNTT1"
        ],
        [
            "id" => "SV004",
            "name" => "Phạm Thị Dung",
            "gender" => "Nữ",
            "class" => "CNTT3"
        ]
    ];
    $faculties = [
    "Công nghệ thông tin",
    "Quản trị kinh doanh",
    "Kế toán",
    "Ngôn ngữ Anh"
    ];
    $classes = [
            "A1" => "CNTT1",
            "A2" => "CNTT2",
            "A3" => "CNTT3",
            "A4" => "CNTT4"
    ];
    $genders = ["Nam", "Nữ", "Khác"];
    $hobbies = [
"LT" => "Lập trình",
"DS" => "Đọc sách",
"AN" => "Âm nhạc",
"DL" => "Du lịch",
"TT" => "Thể thao"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        nav {
            margin-bottom: 20px;
        }
        nav ul {
            list-style: none;
            display: flex;
        }
        nav li {
            background-color: blue;
            flex: 1;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            display: block;
            padding: 20px;
            text-align: center;
        }
        nav ul li:hover {
            background: red;
        }
        .s1 {
            max-width: 700px;
            margin: 0 auto 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }
        .s1 h1 {
            text-align: center;
            color: blue;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .s1 ul {
            list-style: none;
        }
        .s1 li {
            padding: 12px;
            margin-bottom: 10px;
            background: #e7f1ff;
            border-left: 5px solid blue;
            border-radius: 5px;
            transition: 0.3s;
        }
        .s1 li:hover {
            background: #cfe2ff;
            transform: translateX(5px);
        }
        .s2 table{
            width: 100%;
            border-collapse: collapse;
        }
        .s2 thead,
        .s2 td{
            border: 1px solid white;
            padding: 10px;
            text-align: center;
        }
        .s2 thead{
            background-color: blue;
            color:white;
            font-size: 20px;
            font-weight: bold;
            padding: 12px 10px;
            text-align: center;
        }
        .s2 tbody tr:mth-child(odd){
            background-color: #f5f6f7;
        }
        .s2 tbody tr:hover{
            background-color: #d9e7fa;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <?php foreach ($menus as $item) { ?>
                <li><a href="#"><?= $item ?></a></li>
            <?php } ?>
        </ul>
    </nav>

    <section class="s1">
        <h3>Danh sách ngôn ngữ sử dụng trong môn học</h3>
        <ul>
            <?php foreach ($subjects as $sub) { ?>
                <li><?= $sub ?></li>
            <?php } ?>
        </ul>
    </section>

    <section class="s2">
        <h3>Danh sách sinh viên</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã sinh viên</th>
                    <th>Họ và tên</th>
                    <th>Giới tính</th>
                    <th>Lớp</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $item) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $item["id"] ?></td>
                        <td><?= $item["name"] ?></td>
                        <td><?= $item["gender"] ?></td>
                        <td><?= $item["class"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
<section class="s3">
    <h3>ĐĂNG KÝ THÔNG TIN SINH VIÊN</h3>
    <form action="#" method="post">
        <div>
            <label for="fullname">Họ và tên</label>
            <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên">
        </div>

        <div>
            <label for="faculty">Khoa</label>
            <select id="faculty" name="faculty">
                <?php foreach ($faculties as $faculty) { ?>
                    <option><?= $faculty ?></option>
                <?php } ?>
            </select>
        </div>

        <div>
            <label for="class">Lớp</label>
            <select id="class" name="class">
                <?php foreach ($classes as $key => $class) { ?>
                    <option value="<?= $key ?>">
                        <?= $class ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <label>Giới tính</label>
            <?php foreach ($genders as $gender) { ?>
                <label>
                    <input type="radio" name="gender" value="<?= $gender ?>">
                    <?= $gender ?>
                </label>
            <?php } ?>
        </div>

        <div>
            <label>Sở thích</label>
            <?php foreach ($hobbies as $key => $hobby) { ?>
                <label>
                    <input type="checkbox" name="hobbies[]" value="<?= $key ?>">
                    <?= $hobby ?>
                </label>
            <?php } ?>
        </div>

        <div>
            <input type="submit" value="Đăng ký">
            <input type="reset" value="Làm mới">
        </div>
    </form>
</section>
</body>
</html>