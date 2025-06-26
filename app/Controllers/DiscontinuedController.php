<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Controllers\ProductsController;
use App\Core\Flash;
use Exception;
use PDO;
use PDOException;

class DiscontinuedController extends Controller
{
    public function index() : void {
        $stmt = self::pdo()->prepare("select * from discontinued_products");
        $stmt->execute();
        $discontinued = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = ProductsController::getProducts();
        $this->renderAdminView('products/discontinued', ['title' => 'Discontinued Products', 'discontinued' => $discontinued, 'products' => $products]);
    }

    static function allDiscontinuedProducts() : array {
        $stmt = self::pdo()->prepare("SELECT * FROM products WHERE discontinued IS NOT NULL");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function store() : void {

        // Find an existing product
        try{
            $stmt = self::pdo()->prepare("SELECT * FROM products WHERE id = :id");
            $stmt->bindParam(':id', $_POST['product']);
            $stmt->execute();
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (Exception $e) {
            Flash::set('error', 'Product not found in existing products: ' . $e->getMessage());
            header('location: /admin/discontinued_products');
            exit;
        }

        try {
            $stmt = self::pdo()->prepare("INSERT INTO discontinued_products (product_name) VALUES (:product_name)");
            $stmt->bindParam(':product_name', $product['product_name']);
            $stmt->execute();
        }
        catch (Exception $e ) {
            Flash::set('error', 'There was an error when trying to add a new product: ' . $e->getMessage());
            header('location: /admin/discontinued_products');
            exit;
        }

        try {
            $stmt = self::pdo()->prepare("DELETE FROM products WHERE id = :id");
            $stmt->bindParam(':id', $_POST['product']);
            $stmt->execute();
        }
        catch (Exception $e ) {
            Flash::set('error', 'There was an error removing the exiting product from the active products database: ' . $e->getMessage());
            header('location: /products/discontinued_products');
            exit;
        }

        Flash::set('success', 'Product added.');

        header('location: /admin/discontinued_products');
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

    public function delete($id) : void {
        $csrf = $_POST['csrf'] ?? '';
        $id = (int) $id ?? null;
        if (empty($id) || $csrf !== $_SESSION['csrf']) {
            flash::set('error','All fields are required');
            header('location:/admin/discontinued_products');
            exit;
        }
        try {
            $stmt = self::pdo()->prepare("DELETE FROM discontinued_products WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            Flash::set('success','Product deleted successfully');
        }
        catch (PDOException $e) {
            Flash::set('error','There was an error deleting the product: '.$e->getMessage());
        }
        header('location:/admin/discontinued_products');
    }

    private function updateProductField($id, $column, $value) : bool {

        // Make sure $column is a valid column name
        $allowedColumns = ['product_name'];
        if (!in_array($column, $allowedColumns)) {
            throw new Exception("invalid column key: $column");
        }

        $stmt = self::pdo()->prepare("SELECT count(*) as count FROM `discontinued_products` WHERE `id` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            $stmt = self::pdo()->prepare("UPDATE `discontinued_products` SET `$column` = :value WHERE `id` = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':value', $value);
            return $stmt->execute();
        }
        else {
            return false;
        }

    }

}