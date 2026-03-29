<?php
require_once '../models/Book.php';

class BookController {
    private $model;

    public function __construct() {
        $this->model = new Book();
    }

    public function index() {
        $books = $this->model->read();
        include '../views/index.php';
    }

    public function store() {
        if(isset($_POST['submit'])) {
            $this->model->create(
                $_POST['title'],
                $_POST['author'],
                $_POST['category_id']
            );
            header("Location: index.php");
        }
    }

    public function delete() {
        if(isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: index.php");
        }
    }
}
?>