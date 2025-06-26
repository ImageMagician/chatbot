<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use Exception;
use PDO;
use PDOException;

class ProductsController extends Controller
{
    public function index() : void {
        $products = self::allProducts();
        $categories = CategoriesController::getCategories();
        $_SESSION['csrf'] = Controller::generateToken();

        $this->renderAdminView('products/index', ['title' => 'Products', 'products' => $products, 'categories' => $categories]);
    }

    public function addProduct() : void {
        $this->renderAdminView('products/add', ['title' => 'Add Product']);
    }

    public function discontinuedIndex() : void {
        $stmt = self::pdo()->prepare("SELECT * FROM products WHERE discontinued IS NOT NULL");
        $stmt->execute();
        $discontinued = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = ProductsController::getProducts();
        $this->renderAdminView('products/discontinued', ['title' => 'Discontinued Products', 'discontinued' => $discontinued, 'products' => $products]);
    }

    static function allProducts() : array {
        $stmt = self::pdo()->prepare("SELECT * FROM products");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function showSingleProduct($id) : void {
        // Get product
        $stmt = self::pdo()->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        $_SESSION['csrf'] = Controller::generateToken();

        if (!$product) {
            http_response_code(404);
            echo "Product not found.";
            exit;
        }

        // Get categories
        $stmt = self::pdo()->prepare("SELECT * FROM categories");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //Get specs
        $stmt = self::pdo()->prepare("SELECT * FROM `specifications` WHERE `product` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $specs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->renderAdminView('products/product', ['title' => 'Edit Product', 'product' => $product, 'specs' => $specs, 'categories' => $categories]);
    }

    public function store() : void {
        $product_name = $_POST['product_name'] ?? '';
        $category     = $_POST['category'] ?? '';
        $product_link = $_POST['product_link'] ?? '';
        $csrf         = $_POST['csrf'] ?? '';

        if (empty($product_name) || empty($category) || empty($product_link) || empty($csrf) || $csrf !== $_SESSION['csrf']) {
            Flash::set('error','All fields are required');
            header('location:/admin/products');
            exit;
        }

        try {
            $stmt = self::pdo()->prepare("INSERT INTO products (product_name, category, product_link) VALUES (:product_name, :category, :product_link)");
            $stmt->bindParam(':product_name', $product_name);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':product_link', $product_link);
            $stmt->execute();
            Flash::set('success','Product added successfully');
        }
        catch (PDOException $e) {
            Flash::set('error','There was an error adding the new product: '.$e->getMessage());
        }
        header('location:/admin/products');
    }

    public function delete($id) : void {
        $csrf = $_POST['csrf'] ?? '';
        $id = (int) $id ?? null;
        if (empty($id) || $csrf !== $_SESSION['csrf']) {
            flash::set('error','All fields are required');
            header('location:/admin/products');
            exit;
        }
        try {
            $stmt = self::pdo()->prepare("DELETE FROM products WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            Flash::set('success','Product deleted successfully');
        }
        catch (PDOException $e) {
            Flash::set('error','There was an error deleting the product: '.$e->getMessage());
        }
        header('location:/admin/products');
    }

    /**
     * @throws Exception
     */
    public function edit($id) : void {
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
        $allowedColumns = ['product_name', 'category', 'product_link'];
        if (!in_array($column, $allowedColumns)) {
            throw new Exception("invalid column key: $column");
        }

        $stmt = self::pdo()->prepare("SELECT count(*) as count FROM `products` WHERE `id` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            $stmt = self::pdo()->prepare("UPDATE `products` SET `$column` = :value WHERE `id` = :id");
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

    public function addProductSpec() : void {
        $specKey = $_POST['spec_key'] ?? null;
        $specValue = $_POST['spec_value'] ?? null;
        $productId = $_POST['product_id'] ?? null;

        if ( $specValue === null || $specKey === null || $productId === null ) {
            Flash::set('error', 'Please make sure all fields are filled out.');
            header('location: /admin/products/' . $productId);
            exit;
        }

        $stmt = self::pdo()->prepare("INSERT INTO `specifications` (`product`, `spec_key`, `spec_value`) VALUES (:product, :spec_key, :spec_value)");
        $stmt->bindParam(':product', $productId);
        $stmt->bindParam(':spec_key', $specKey);
        $stmt->bindParam(':spec_value', $specValue);
        $stmt->execute();
        Flash::set('success', 'New specification has been added.');
        header('location: /admin/products/' . $productId);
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

        $stmt = self::pdo()->prepare("SELECT count(*) as count FROM `specifications` WHERE `id` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            $stmt = self::pdo()->prepare("UPDATE `specifications` SET `$specKey` = :specValue WHERE `id` = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':specValue', $specValue);
            return $stmt->execute();
        }
        else {
            return false;
        }
    }

    public function deleteProductSpec($id) : void {
        $stmt = self::pdo()->prepare("DELETE FROM `specifications` WHERE `id` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        Flash::set('success', 'Specification deleted.');
        header('location: /admin/products/' . $_POST['product_id']);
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