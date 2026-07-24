# MVC Mini

## Cấu trúc

```
Request
    │
    ▼
index.php
    │
    ▼
CategoryController
    │
    ▼
CategoryModel
    │
    ▼
Database
    │
    ▼
View
    │
    ▼
Browser
```

## Chức năng

- Hiển thị danh mục
- Thêm
- Sửa
- Xóa

## Thành phần

### Model

- Kết nối MySQL
- Thực hiện CRUD

### Controller

- Nhận Request
- Gọi Model
- Chọn View

### View

- Hiển thị HTML
- Không chứa SQL

## Router

```
index.php?controller=category&action=index
index.php?controller=category&action=create
index.php?controller=category&action=edit&id=1
index.php?controller=category&action=delete&id=1
```