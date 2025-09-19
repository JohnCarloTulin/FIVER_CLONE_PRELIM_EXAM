<?php
require_once 'Database.php';

class Categories extends Database {

    // Fetch all categories
    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_id ASC";
        return $this->executeQuery($sql);
    }

    // Fetch all subcategories with their category names
    public function getAllSubcategories() {
        $sql = "SELECT s.*, c.name AS category_name 
                FROM subcategories s
                JOIN categories c ON s.category_id = c.category_id
                ORDER BY subcategory_id ASC";
        return $this->executeQuery($sql);
    }

    // Add a new category
    public function addCategory($name) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        return $this->executeNonQuery($sql, [$name]);
    }

    // Add a new subcategory
    public function addSubcategory($category_id, $name) {
        $sql = "INSERT INTO subcategories (category_id, name) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $name]);
    }

    // Update category
    public function updateCategory($id, $name) {
        $sql = "UPDATE categories SET name = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $id]);
    }

    // Update subcategory
    public function updateSubcategory($id, $name, $category_id) {
        $sql = "UPDATE subcategories SET name = ?, category_id = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$name, $category_id, $id]);
    }

    // Delete category (and its subcategories)
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    // Delete subcategory
    public function deleteSubcategory($id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }


}
