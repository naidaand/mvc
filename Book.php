<?php
require_once '../config/database.php';

class Book {
    private $conn;
    private $table = "books";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function read() {
        $query = "SELECT b.id, b.title, b.author, c.name as category 
                  FROM books b 
                  JOIN categories c ON b.category_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create($title, $author, $category_id) {
        $query = "INSERT INTO books SET title=?, author=?, category_id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$title, $author, $category_id]);
    }

    public function delete($id) {
        $query = "DELETE FROM books WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>