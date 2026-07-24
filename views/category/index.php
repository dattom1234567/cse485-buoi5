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
    <title>Danh mục</title>
</head>
<body>

<h1>Danh mục</h1>

<p>
    <a href="index.php?controller=category&action=create">
        + Thêm mới
    </a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Mô tả</th>
        <th>Thao tác</th>
    </tr>

    <?php foreach ($categories as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= h($row['name']) ?></td>
        <td><?= h($row['description'] ?? '') ?></td>
        <td>
            <a href="index.php?controller=category&action=edit&id=<?= $row['id'] ?>">Sửa</a>
            |
            <a href="index.php?controller=category&action=delete&id=<?= $row['id'] ?>"
               onclick="return confirm('Bạn có chắc muốn xóa?')">
                Xóa
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>