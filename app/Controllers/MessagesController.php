<?php
namespace App\Controllers;

use App\Core\Flash;
use Exception;
use PDO;

class MessagesController extends Controller {

    public function defineApiKey() : string {
        $stmt = $this->pdo()->prepare("SELECT * FROM `api_key` where `name` = :name");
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

        $stmt = $this->pdo()->prepare($sql);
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
    public function newCategoriesProductsSpecs() : array {
        $sql = "
             SELECT c.id AS category_id, c.category_name AS category_name, 
                   p.id AS product_id, p.product_name AS product_name, p.product_link AS product_link,
                   s.id as spec_id, s.spec_key, s.spec_value
             FROM categories c
             LEFT JOIN products p ON c.id = p.category
             LEFT JOIN specifications s ON p.id = s.product
             ORDER BY c.id, p.id, s.id
        ";

        $stmt = $this->pdo()->prepare($sql);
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
                    'id' => $row['spec_id'],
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

    public function getGeneralMessages() : array {
        $stmt = $this->pdo()->prepare("SELECT * FROM `general_messages`");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function convertGeneralMessages() : string {
        $array = $this->getGeneralMessages();

        $string = "";

        foreach($array as $row) {
            $string .= $row['message'] . "\n";
        }

        return $string;
    }

    public function newSystemMessage() : void {
        try {
            $stmt = $this->pdo()->prepare("insert into general_messages (message) values (:message)");
            $stmt->bindValue(':message', $_POST['message']);
            $stmt->execute();
            Flash::set('success', 'New general message has been saved.');
        }
        catch(Exception $e) {
            Flash::set('error', 'New general message: ' . $e->getMessage());
        }

        header('location: /admin');
    }


    /**
     * @throws Exception
     */
    public function edit($id) : void {
        $data = json_decode(file_get_contents('php://input'), true);
        $column = $data['property'] ?? null;
        $value = $data['value'] ?? null;

        if (!$column) {
            echo json_encode(['error' => 'No column provided.', 'column' => $column, 'value' => $value]);
            return;
        }
        if (!$value) {
            echo json_encode(['error' => 'No value provided.']);
            return;
        }

        $updated = $this->updateGeneralMessage($id, $column, $value);

        echo json_encode([
            'success' => $updated,
            'message' => $updated ? 'Updated successfully' : 'DB update failed'
        ]);
    }

    public function updateGeneralMessage($id, $column, $value) : bool {

        $accepted_columns = ['message'];
        if (!in_array($column, $accepted_columns)) {
            Flash::set('error', 'Invalid column provided.');
            return false;
        }

        try {
            $stmt = $this->pdo()->prepare("UPDATE general_messages SET `message` = :message WHERE `id` = :id");
            $stmt->bindValue(':message', $value);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            Flash::set('success','Message updated');
            return true;
        }
        catch(Exception $e) {
            Flash::set('error', 'Error editing message: ' . $e->getMessage());
            return false;
        }

    }

    public function deleteSystemMessage() : void {
        if ( empty($_POST['id']) || ( empty( $_POST['csrf'] ) && $_POST['csrf'] !== $_SESSION['csrf'] ) ) {
            Flash::set('error', 'Missing information to delete message.');
        }
        else {
            try {
                $stmt = $this->pdo()->prepare("DELETE FROM `general_messages` WHERE `id` = :id");
                $stmt->bindValue(':id', $_POST['id']);
                $stmt->execute();
                Flash::set('success','Message deleted');
            }
            catch(Exception $e) {
                Flash::set('error', 'There was an error deleting the system message: ' . $e->getMessage());
            }
        }
        header('location: /admin');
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

    public function newCategory() : void {

    }

    public function editCategory() : void {
        try {
            $stmt = $this->pdo()->prepare("UPDATE categories SET category_name = :category_name WHERE id = :id");
            $stmt->bindValue(':category_name', $_POST['message']);
            $stmt->bindValue(':id', $_POST['message_id']);
            $stmt->execute();
            Flash::set('success', 'Category updated');
        }
        catch(Exception $e) {
            Flash::set('error', 'Edit Category: ' . $e->getMessage());
        }
        header('location: /admin');
    }

    public function deleteCategory() : void {
        $stmt = $this->pdo()->prepare("SELECT count(*) as count FROM products WHERE `category` = :id");
        $stmt->bindValue(':id', $_POST['category_id']);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            Flash::set('error', 'You cannot delete a category that has products associated with it.');
        }
        else {
            try {
                $stmt = $this->pdo()->prepare("DELETE FROM categories WHERE `id` = :id");
                $stmt->bindValue(':id', $_POST['category_id']);
                $stmt->execute();
                Flash::set('success', "Category successfully deleted.");
            }
            catch (Exception $e) {
                Flash::set('error', "Delete category: " . $e->getMessage());
            }
        }

        header('location: /admin');
    }

    public function getProducts() : array {
        $sql = "SELECT * FROM  `products`";
        $stmt = $this->pdo()->query($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function convertProductLinks() : string {
        $results = $this->getProducts();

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

    public function addProduct() : void {
        try {
            $stmt = $this->pdo()->prepare("INSERT INTO products (product_name, category, product_link) values (:product_name, :category, :link)");
            $stmt->bindValue(':product_name', $_POST['product_name']);
            $stmt->bindValue('category', $_POST['category']);
            $stmt->bindValue('link', $_POST['product_link']);
            $stmt->execute();
            Flash::set('success', 'New product has been added.');
        }
        catch(Exception $e) {
            Flash::set('error', 'There was an error adding the product: ' . $e->getMessage());
        }
        header('location: /admin');
    }

    public function editProduct() : void {
        try {
            $stmt = $this->pdo()->prepare("UPDATE products SET product_name = :product_name, category = :category, product_link = :link WHERE id = :id");
            $stmt->bindValue(':product_name', $_POST['product_name']);
            $stmt->bindValue(':category', $_POST['category']);
            $stmt->bindValue(':link', $_POST['product_link']);
            $stmt->bindValue('id', $_POST['message_id']);
            $stmt->execute();
            Flash::set('success', 'Product updated');
        }
        catch (Exception $e) {
            Flash::set('error','Edit product query: ' . $e->getMessage());
        }
        header('location: /admin');
    }

    public function deleteProduct() : void {
        $stmt = $this->pdo()->prepare("SELECT count(*) as count FROM specifications WHERE `product` = :id");
        $stmt->bindValue(':id', $_POST['product_id']);
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            Flash::set('error', 'You cannot delete a product that has specifications associated with it.');
        }
        else {
            try {
                $stmt = $this->pdo()->prepare("DELETE FROM products WHERE id = :id");
                $stmt->bindValue(':id', $_POST['product_id']);
                $stmt->execute();
                Flash::set('success', "Product successfully deleted.");
            } catch (Exception $e) {
                Flash::set('error', "Delete product: " . $e->getMessage());
            }
        }
        header('location: /admin');
    }

    public function getDiscontinuedProducts() : array
    {
        $stmt = $this->pdo()->query("SELECT * FROM `discontinued_products`");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function convertDiscontinuedProducts() : string {
        $result = $this->getDiscontinuedProducts();
        $string = "## Discontinued Products:\n";
        $string .= "Never reference the following products unless specifically requested. These products have been discontinued:\n";
        foreach ($result as $row) {
            $string .= "- " . $row['product_name'] . "\n";
        }

        $string .= "\n";

        return $string;
    }

    public function getDocumentUploads() : array|bool {
        try {
            $stmt = $this->pdo()->prepare("SELECT * FROM `pdf_files`");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Exception $e) {
            $_SESSION['error'] = 'Document uploads: ' . $e->getMessage();
            return false;
        }
    }

    public function convertDocumentUploads() : string {
        $result = $this->getDocumentUploads();
        $string = "## Document Uploads:\n";
        foreach($result as $row) {
            $string .= "### " . $row['pdf_name'] . "\n";
            $string .= $row['pdf_content'] . "\n";
        }
        return $string;
    }

    private function includes() : void {
        require_once(__DIR__ . '/dbconnect.php');
    }
}
