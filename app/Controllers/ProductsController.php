<?php

namespace App\Controllers;

use App\Controllers\Controller;
use PDO;

class ProductsController extends Controller
{
    public function show($id) : void {
        $stmt = $this->pdo()->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        var_dump($product);

        if (!$product) {
            http_response_code(404);
            echo "Product not found.";
            return;
        }

        $this->renderAdminView('admin/product.php');
    }

}