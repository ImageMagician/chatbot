<?php
namespace App\Controllers;

use Exception;
use PDO;

class MessagesController extends Controller {

    static function defineApiKey() : string {
        $stmt = self::pdo()->prepare("SELECT * FROM `api_key` where `name` = :name");
        $stmt->bindValue(':name', 'openai');
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['api_key'];
    }

    private function pullCategoriesProductsSpecs() : array {

        $sql = "
             SELECT c.id AS category_id, c.category_name AS category_name, 
                   p.id AS product_id, p.product_name AS product_name, p.product_link AS product_link,
                   s.id as spec_id, s.spec_key, s.spec_value
             FROM categories c
             LEFT JOIN products p ON c.id = p.category
             LEFT JOIN specifications s ON p.id = s.product
             ORDER BY c.id, p.id, s.id
        ";

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categories = [];
        foreach($results as $row) {
            $category_id = $row['category_id'];
            $product_id = $row['product_id'];

            // Add category if it doesn't exist
            if (!isset($categories[$category_id])) {
                $categories[$category_id] = [
                    'id' => $category_id,
                    'name' => $row['category_name'],
                    'products' => [],
                ];
            }

            // Add product if it doesn't exist
            if ($product_id) {
                if (!isset($categories[$category_id]['products'][$product_id])) {
                    $categories[$category_id]['products'][$product_id] = [
                        'id' => $product_id,
                        'name' => $row['product_name'],
                        'link' => $row['product_link'],
                        'specifications' => [],
                    ];
                }
            }

            // Add specifications if they exist
            if ($row['spec_id']) {
                $categories[$category_id]['products'][$product_id]['specifications'][] = [
                    'key' => $row['spec_key'],
                    'value' => $row['spec_value'],
                ];
            }
        }

        foreach ($categories as &$category) {
            $category['products'] = array_values($category['products']);
        }

        return $categories;
    }

    static function getGeneralMessages() : array {
        $stmt = self::pdo()->prepare("SELECT * FROM `general_messages`");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function convertGeneralMessages() : string {
        $array = self::getGeneralMessages();

        $string = "";

        foreach($array as $row) {
            $string .= $row['message'] . "\n";
        }

        return $string;
    }

    public function convertCategories() : string {
        $categories = $this->pullCategoriesProductsSpecs();

        $string = "## Categories:\n";

        foreach($categories as $category) {
            $string .= "### " . $category['name'] . "\n";

            foreach($category['products'] as $product ) {
                $string .= "- " . $product['name'] . "\n";
            }

            $string .= "\n";
        }

        return $string;
    }

    public function convertProductLinks() : string {
        $results = ProductsController::allProducts();

        $string = "## Product Links:\n";
        foreach($results as $row) {
            $string .= "**" . $row['product_name'] . "**: " . $row['product_link'] . "\n";
        }
        $string .= "\n";
        return $string;
    }

    public function convertProductSpecs() : string {
        $categories = $this->pullCategoriesProductsSpecs();
        $string = "## Product Specifications:\n";
        foreach($categories as $category) {
            foreach($category['products'] as $product) {
                $string .= "### " . $product['name'] . "\n";
                foreach($product['specifications'] as $spec) {
                    $string .= "- **" . $spec['key'] . "**: " . $spec['value'] . "\n";
                }
            }
        }
        return $string;
    }

    public function convertDiscontinuedProducts() : string {
        $result = DiscontinuedController::allDiscontinuedProducts();
        $string = "## Discontinued Products:\n";
        $string .= "Never reference the following products unless specifically requested. These products have been discontinued:\n";
        foreach ($result as $row) {
            $string .= "- " . $row['product_name'] . "\n";
        }

        $string .= "\n";

        return $string;
    }

    public function convertDocumentUploads() : string {
        $files = glob(__DIR__ . '/../../public/uploads/*.{pdf,txt}', GLOB_BRACE);
        $string = "## Document Uploads:\n";
        foreach ( $files as $file ) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            switch ($extension) {
                case 'pdf' :
                    $converter = new DocumentsController();
                    $string .= $converter->extractTextFromPDF( $file );
                    break;
                case 'txt' :
                    $string .= file_get_contents( $file );
                    break;
            }
            $string .= "\n\n---\n\n";
        }
        return $string; // limit prompt size
    }

}
