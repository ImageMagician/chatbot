<?php

namespace App\Controllers;

use App\Controllers\ProductsController;
use App\Core\Database;
use App\Core\Flash;
use Exception;
use PDO;

class CategoriesController extends Controller
{
    public function index() : void {
        $categories = $this->getCategories();

        $products = ProductsController::getProducts();
        $productsNoCategory = ProductsController::getProductsNoCategory();

        $this->renderAdminView('categories/index', ['title' => 'Categories', 'categories' => $categories, 'products' => $products, 'productsNoCategory' => $productsNoCategory]);
    }

    public function store() : void {
        $category = $this->getCategories();
        $category = array_column($category, 'category_name');
        $match = false;
        foreach ($category as $cat) {
            if (strtolower($cat) === strtolower($_POST['category_name'])) {
                $match = true;
            }
        }

        if ($match) {
            Flash::set('error', 'Category already exists.');
            Flash::setArray('categories', $this->getCategories());
            header('location: /admin/categories');
            exit;
        }

        try {
            $stmt = $this->pdo()->prepare("INSERT INTO categories (category_name) values (:category_name)");
            $stmt->bindValue(':category_name', $_POST['category_name']);
            $stmt->execute();
            Flash::set('success', 'New category has been added.');
        }
        catch(Exception $e) {
            Flash::set('error', 'There was an error when trying to add a new category: ' . $e->getMessage());
        }

        header("location: /admin/categories");
    }

    /**
     * @throws Exception
     */
    public function update($id) : void {
        $data = json_decode(file_get_contents('php://input'), true);
        $column = $data['property'] ?? null;
        $value = $data['value'] ?? null;

        $validColumns = ['category_name'];
        if (!in_array($column, $validColumns)) {
            Flash::set('error', "Invalid column name.");
            header('location: /admin/categories');
            exit;
        }

        $cat = $this->getSingleCategory($id);
        if (!$cat) {
            Flash::set('error', 'Category does not exist.');
            header('location: /admin/categories');
            exit;
        }

        try {
            $stmt = $this->pdo()->prepare("UPDATE categories SET $column = :category_name WHERE id = :id");;
            $stmt->bindValue(':category_name', $value);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            echo json_encode(['success' => true]);
        }
        catch(Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function delete($id) : void {
        // Check if the category exists
        $cat = $this->getSingleCategory($id);
        if (!$cat) {
            Flash::set('error', 'Category does not exist.');
            header('location: /admin/categories');
            exit;
        }

        // Check if any products are associated with the category
        $stmt = $this->pdo()->prepare("SELECT count(*) as `count` FROM products WHERE category = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        if ($count > 0) {
            Flash::set('error', 'Category cannot be deleted because it has products associated with it.');
            header('location: /admin/categories');
            exit;
        }

        try {
            $stmt = $this->pdo()->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            Flash::set('success', 'Category deleted.');
        }
        catch(Exception $e) {
            Flash::set('error', 'There was an error when trying to delete the category: ' . $e->getMessage());
        }

        header('location: /admin/categories');
    }

    // Helper methods

    public static function getCategories() : array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSingleCategory($id) :bool {
        $stmt = $this->pdo()->prepare("SELECT count(*) as `count` FROM categories WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            return true;
        }
        else {
            return false;
        }
    }

    public function fetchCategories() : array {
        $categories = $this->getCategories();

        header('Content-Type: application/json');
        echo json_encode($categories);
        exit;
    }
}