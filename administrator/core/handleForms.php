<?php

require_once '../classloader.php';
require_once '../classes/Categories.php';

if (isset($_POST['loginAdminBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $user = $userObj->loginUser($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role']; // will be 'fiverr_administrator'
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['message'] = "Invalid administrator credentials!";
            $_SESSION['status'] = "400";
        }
    } else {
        $_SESSION['message'] = "Please enter email and password!";
        $_SESSION['status'] = "400";
    }
}

// Add category
if (isset($_POST['addCategoryBtn'])) {
    $name = htmlspecialchars($_POST['category_name']);
    $categoryObj->addCategory($name);
    header("Location: ../manage_categories.php");
    exit;
}

// Edit category
if (isset($_POST['editCategoryBtn'])) {
    $id = $_POST['category_id'];
    $name = htmlspecialchars($_POST['category_name']);
    $categoryObj->updateCategory($id, $name);
    header("Location: ../manage_categories.php");
    exit;
}

// Delete category
if (isset($_POST['deleteCategoryBtn'])) {
    $id = $_POST['category_id'];
    $categoryObj->deleteCategory($id);
    header("Location: ../manage_categories.php");
    exit;
}

// Add subcategory
if (isset($_POST['addSubcategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $name = htmlspecialchars($_POST['subcategory_name']);
    $categoryObj->addSubcategory($category_id, $name);
    header("Location: ../manage_categories.php");
    exit;
}

// Edit subcategory
if (isset($_POST['editSubcategoryBtn'])) {
    $id = $_POST['subcategory_id'];
    $name = htmlspecialchars($_POST['subcategory_name']);
    $category_id = $_POST['category_id'];
    $categoryObj->updateSubcategory($id, $name, $category_id);
    header("Location: ../manage_categories.php");
    exit;
}

// Delete subcategory
if (isset($_POST['deleteSubcategoryBtn'])) {
    $id = $_POST['subcategory_id'];
    $categoryObj->deleteSubcategory($id);
    header("Location: ../manage_categories.php");
    exit;
}

// Register
if (isset($_POST['registerAdminBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password)) {
                    $_SESSION['message'] = "Administrator registered successfully!";
                    $_SESSION['status'] = "200";
                    header("Location: ./login.php");
                    exit;
                } else {
                    $_SESSION['message'] = "Error occurred during admin registration!";
                    $_SESSION['status'] = "400";
                }
            } else {
                $_SESSION['message'] = "Username already taken!";
                $_SESSION['status'] = "400";
            }
        } else {
            $_SESSION['message'] = "Passwords do not match!";
            $_SESSION['status'] = "400";
        }
    } else {
        $_SESSION['message'] = "Please fill all fields!";
        $_SESSION['status'] = "400";
    }
}

// Login button
if (isset($_POST['loginAdminBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $user = $userObj->loginUser($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['message'] = "Invalid administrator credentials!";
            $_SESSION['status'] = "400";
        }
    } else {
        $_SESSION['message'] = "Please enter email and password!";
        $_SESSION['status'] = "400";
    }
}


?>