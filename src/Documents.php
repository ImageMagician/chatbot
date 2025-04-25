<?php

use App\Core\DBConnect;

require_once "dbconnect.php";

class Documents extends DBConnect
{
    public function convertFile($file) : bool {
        $title = pathinfo($file['name'], PATHINFO_FILENAME);
        $link = basename($file['name']);
        $html = shell_exec("pdftohtml -i -stdout {$file['tmp_name']}");

        // use DOMDocument to parse the HTML
        $dom = new DOMDocument();

        // Suppress HTML5 warnings
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        // Get the content of the html body
        $body = $dom->getElementsByTagName('body')->item(0);

        try {
            $stmt = $this->pdo()->prepare("INSERT INTO pdf_files (pdf_name, pdf_link, pdf_content) VALUES (:pdf_name, :pdf_link, :pdf_content)");
            $stmt->bindParam(':pdf_name', $title);
            $stmt->bindParam(':pdf_link', $link);
            $stmt->bindParam(':pdf_content', $body->nodeValue);
            $stmt->execute();
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function uploadFile($file) : bool {
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . 'uploads/';
        $uploadedFile = $upload_dir . basename($file['name']);;

        try {
            move_uploaded_file($file['tmp_name'], $uploadedFile);
            return true;
        }
        catch (Exception $e) {
            return false;
        }
    }
}