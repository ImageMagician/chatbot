<?php

namespace App\Controllers;

use App\Controllers\CategoriesController;
use App\Core\Database;
use Exception;
use PDO;

class ProductsController extends Controller
{
    public function index() : void {
        $stmt = $this->pdo()->prepare("SELECT * FROM products");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categories = CategoriesController::getCategories();

        $this->renderAdminView('products/index', ['title' => 'Products', 'products' => $products, 'categories' => $categories]);
    }
    public function addProduct() : void {
        $this->renderAdminView('products/add', ['title' => 'Add Product']);
    }

    public function showSingleProduct($id) : void {
        // Get product
        $stmt = $this->pdo()->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            http_response_code(404);
            echo "Product not found.";
            exit;
        }

        // Get categories
        $stmt = $this->pdo()->prepare("SELECT * FROM categories");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //Get specs
        $stmt = $this->pdo()->prepare("SELECT * FROM `specifications` WHERE `product` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $specs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->renderAdminView('products/product', ['title' => 'Edit Product', 'product' => $product, 'specs' => $specs, 'categories' => $categories]);;
    }

    /**
     * @throws Exception
     */
    public function editProduct($id) : void {
        $data = json_decode(file_get_contents('php://input'), true);
        $column = $data['property'] ?? null;
        $value = $data['value'] ?? null;

        if (!$column) {
            echo json_encode(['error' => 'No column provided.']);
            return;
        }
        if (!$value) {
            echo json_encode(['error' => 'No value provided.']);
            return;
        }

        $updated = $this->updateProductField($id, $column, $value);

        echo json_encode([
            'success' => $updated,
            'message' => $updated ? 'Updated successfully' : 'DB update failed'
        ]);
    }

    /**
     * @throws Exception
     */
    private function updateProductField($id, $column, $value) : bool {

        // Make sure $column is a valid column name
        $allowedColumns = ['category', 'product_link'];
        if (!in_array($column, $allowedColumns)) {
            throw new Exception("invalid column key");
        }

        $stmt = $this->pdo()->prepare("SELECT count(*) as count FROM `products` WHERE `id` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            $stmt = $this->pdo()->prepare("UPDATE `products` SET `$column` = :value WHERE `id` = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':value', $value);
            return $stmt->execute();
        }
        else {
            return false;
        }
    }

    /**
     * @throws Exception
     */
    public function editProductSpec($id) : void {
        $data = json_decode(file_get_contents('php://input'), true);;
        $specKey = $data['property'] ?? null;
        $specValue = $data['value'] ?? null;

        if (!$specValue) {
            echo json_encode(['error' => 'No value provided.']);
            return;
        }
        if (!$specKey) {
            echo json_encode(['error' => 'No key provided.']);
            return;
        }

        $updated = $this->updateSpecField($id, $specKey, $specValue);

        echo json_encode([
            'success' => $updated,
            'message' => $updated ? 'Updated successfully' : 'DB update failed'
        ]);
    }

    /**
     * @throws Exception
     */
    private function updateSpecField($id, $specKey, $specValue) : bool {

        // Make sure $specKey is a valid column name
        $allowedColumns = ['spec_key', 'spec_value'];
        if (!in_array($specKey, $allowedColumns)) {
            throw new Exception("invalid spec key");
        }

        $stmt = $this->pdo()->prepare("SELECT count(*) as count FROM `specifications` WHERE `product` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            $stmt = $this->pdo()->prepare("UPDATE `specifications` SET `$specKey` = :specValue WHERE `id` = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':specValue', $specValue);
            return $stmt->execute();
        }
        else {
            return false;
        }
    }

    private function jsonEncode() {
        return json_decode(file_get_contents('php://input'), true);
    }

    public static function getProducts() : array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM products");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getProductsNoCategory() : array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = 0");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}