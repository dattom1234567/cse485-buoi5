<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index()
    {
        $categories = $this->model->all();

        require __DIR__ . '/../views/category/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            $this->model->create($name, $description ?: null);

            $_SESSION['success'] = "Thêm thành công.";

            header("Location:index.php");
            exit;
        }

        require __DIR__ . '/../views/category/create.php';
    }

    public function edit()
    {
        $id = (int)($_GET['id'] ?? 0);

        $category = $this->model->find($id);

        if (!$category) {
            die("Không tìm thấy.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            $this->model->update($id, $name, $description ?: null);

            $_SESSION['success'] = "Cập nhật thành công.";

            header("Location:index.php");
            exit;
        }

        require __DIR__ . '/../views/category/edit.php';
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);

        $this->model->delete($id);

        $_SESSION['success'] = "Xóa thành công.";

        header("Location:index.php");
        exit;
    }
}