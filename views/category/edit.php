<?php

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sửa danh mục</title>
</head>

<body>

<h1>Sửa danh mục</h1>

<form method="post">

    <p>
        Tên danh mục
        <br>
        <input
            type="text"
            name="name"
            value="<?= h($category['name']) ?>"
            required>
    </p>

    <p>
        Mô tả
        <br>
        <input
            type="text"
            name="description"
            value="<?= h($category['description'] ?? '') ?>">
    </p>

    <p>
        <button type="submit">Cập nhật</button>
    </p>

</form>

<p>
    <a href="index.php?controller=category&action=index">
        Quay lại
    </a>
</p>

</body>
</html>