<?php

namespace App\Controllers;

use App\Controllers\Controller;
use PDO;

class ProductsController extends Controller
{
    public function show($id) : void {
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

        //Get specs
        $stmt = $this->pdo()->prepare("SELECT * FROM `specifications` WHERE `product` = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $specs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->renderAdminView('product', ['product' => $product, 'specs' => $specs]);
    }

}