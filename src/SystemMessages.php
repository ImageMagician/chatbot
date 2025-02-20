<?php

class SystemMessage {
    private DBConnect $conn;
    private PDO|string $pdo;

    function __construct() {
        $this->includes();

        $this->conn = new DBConnect();
        $this->pdo = $this->conn->pdo();
    }

    public function defineApiKey() : string {
        $stmt = $this->pdo->prepare("SELECT * FROM `api_key` where `name` = :name");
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

        $stmt = $this->pdo->prepare($sql);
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

        $stmt = $this->pdo->prepare($sql);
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
        $stmt = $this->pdo->prepare("SELECT * FROM `general_messages`");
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

    public function newGeneralMessage(array $post) : bool {
        try {
            $stmt = $this->pdo->prepare("insert into general_messages (message) values (:message)");
            $stmt->bindValue(':message', $post['message']);
            $stmt->execute();
        }
        catch(PDOException $e) {
            $_SESSION['error'] = 'New general message: ' . $e->getMessage();
            return false;
        }

        return true;
    }
    public function editGeneralMessage(array $post) : bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE general_messages SET `message` = :message WHERE `id` = :id");
            $stmt->bindValue(':message', $post['message']);
            $stmt->bindValue(':id', $post['message_id']);
            $stmt->execute();
        }
        catch(PDOException $e) {
            $_SESSION['error'] = 'Edit general message: ' . $e->getMessage();
            return false;
        }

        return true;
    }

    public function deleteGeneralMessage(int $id) : bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `general_messages` WHERE `id` = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();
        }
        catch(PDOException $e) {
            $_SESSION['error'] = 'Delete general message: ' . $e->getMessage();
            return false;
        }
        return true;
    }

    public function getCategories() : array {
        $stmt = $this->pdo->prepare("SELECT * FROM categories");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function addCategory(array $post) : bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO categories (category_name) values (:category_name)");
            $stmt->bindValue(':category_name', $post['message']);
            $stmt->execute();
            return true;
        }
        catch(PDOException $e) {
            $_SESSION['error'] = 'Add category: ' . $e->getMessage();
            return false;
        }
    }

    public function editCategory(array $post) : bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE categories SET category_name = :category_name WHERE id = :id");
            $stmt->bindValue(':category_name', $post['message']);
            $stmt->bindValue(':id', $post['message_id']);
            $stmt->execute();
            return true;
        }
        catch(PDOException $e) {
            $_SESSION['error'] = 'Edit Category: ' . $e->getMessage();
            return false;
        }
    }

    public function deleteCategory(int $id) : bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM categories WHERE `id` = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $_SESSION['flash'] = "Category successfully deleted.";
            return true;
        }
        catch (Exception $e) {
            $_SESSION['flash'] = "Delete category: " . $e->getMessage();
            return false;
        }
    }

    public function getProducts() : array {
        $sql = "SELECT * FROM  `products`";
        $stmt = $this->pdo->query($sql);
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

    public function getProductsSpecs() : array {
        $categories = $this->pullCategoriesProductsSpecs();
        $products = [];
        foreach($categories as $category) {
            foreach($category['products'] as $product) {
                $products[$product['name']]['id'] = $product['id'];
                foreach($product['specifications'] as $spec) {
                    $products[$product['name']][$spec['key']] = $spec['value'];
                }
            }
        }
        return $products;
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

    public function updateProduct($post) : bool {
        var_dump($post);

        try {
            $stmt = $this->pdo->prepare("UPDATE products SET product_name = :product_name WHERE id = :id");
            $stmt->bindValue(':id', $post['message_id'], PDO::PARAM_INT);
            $stmt->bindValue(':product_name', $post['message']);
            $stmt->execute();
            return true;
        }
        catch (Exception $e) {
            echo "Edit product query: " . $e->getMessage();
            die();
        }
    }

    public function getDiscontinuedProducts() : array
    {
        $stmt = $this->pdo->query("SELECT * FROM `discontinued_products`");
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
            $stmt = $this->pdo->prepare("SELECT * FROM `pdf_files`");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e) {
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
