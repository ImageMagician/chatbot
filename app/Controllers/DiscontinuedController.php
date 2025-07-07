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
        $discontinued = self::allDiscontinuedProducts();

        // This is for the list of products to push to "discontinued"
        $products = ProductsController::allProducts();
        $this->renderAdminView('products/discontinued', ['title' => 'Discontinued Products', 'discontinued' => $discontinued, 'products' => $products]);
    }

    static function allDiscontinuedProducts() : array {
        $stmt = self::pdo()->prepare("SELECT * FROM products WHERE discontinued IS NOT NULL");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @throws Exception
     */
    public function store() : void {
        // Find an existing product
        $ProductsController = new ProductsController;
        $product = $ProductsController->singleProduct($_POST['product']);

        if ( !empty( $product ) ) {
            try {
                $stmt = self::pdo()->prepare("UPDATE products SET discontinued = 1 WHERE id = :id");
                $stmt->bindParam(':id', $product['id']);
                $stmt->execute();
                Flash::set('success', 'Product added to discontinued list.');
            }
            catch (Exception $e ) {
                Flash::set('error', 'There was an error when trying to add a new product: ' . $e->getMessage());
            }
        }
        else {
            Flash::set('error', 'Product not found in existing products.');
        }

        header('location: /admin/discontinued');
    }

    /**
     * @throws Exception
     */
    public function delete( int $id ) : void {
        $csrf = $_POST['csrf'] ?? '';

        if ( empty( $id ) || $csrf !== $_SESSION['csrf'] ) {
            flash::set('error','All fields are required');
            header('location:/admin/discontinued');
            exit;
        }

        $ProductsController = new ProductsController;
        $product = $ProductsController->singleProduct($id);

        if ( !empty( $product ) ) {
            try {
                $stmt = self::pdo()->prepare( "UPDATE products SET discontinued = NULL WHERE id = :id" );
                $stmt->bindParam( ':id', $id, PDO::PARAM_INT );
                $stmt->execute();
                Flash::set( 'success','Product removed from "discontinued" list successfully' );
            }
            catch (PDOException $e) {
                Flash::set( 'error','There was an error removing the product from the discontinued list: '.$e->getMessage() );
            }
        }
        header( 'location:/admin/discontinued' );
    }

    /**
     * @throws Exception
     */
    public function edit(int $id) : void {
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
    private function updateProductField(int $id, string $column, string $value ) : bool {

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