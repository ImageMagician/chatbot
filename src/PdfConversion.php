<?php

use App\Core\DBConnect;

class PdfConversion
{
    private DBConnect $conn;
    private PDO|string $pdo;

    public function __construct() {
        $this->includes();
        $this->conn = new DBConnect();
        $this->pdo = $this->conn->pdo();
    }

    public function convertFile($pdf) : string {
        return shell_exec("pdftotext {$pdf} -");
    }

    public function saveToDatabase($filename, $text) : bool {
        $stmt = $this->pdo->prepare("INSERT INTO `pdf_conversion` (`pdf_name`,`pdf_contents`) VALUES(:name, :text)");
        $stmt->bindParam(':name', $filename);
        $stmt->bindParam(':text', $text);
        if ( !$stmt->execute() ) {
            return false;
        }
        return true;
    }

    private function includes() : void {
        require_once(__DIR__ . '/dbconnect.php');
    }
}