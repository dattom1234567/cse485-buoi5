<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm danh mục</title>
</head>

<body>

<h1>Thêm danh mục</h1>

<form method="post">

    <p>
        Tên danh mục
        <br>
        <input type="text" name="name" required>
    </p>

    <p>
        Mô tả
        <br>
        <input type="text" name="description">
    </p>

    <p>
        <button type="submit">Lưu</button>
    </p>

</form>

<p>
    <a href="index.php?controller=category&action=index">
        Quay lại
    </a>
</p>

</body>
</html>