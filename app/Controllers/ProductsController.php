<?php

namespace App\Controllers;

use App\Controllers\Controller;
use Exception;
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

    public function editProductSpec($id) : void {
        $data = json_decode(file_get_contents('php://input'), true);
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

        // Make sure $specKey is valid column name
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
}