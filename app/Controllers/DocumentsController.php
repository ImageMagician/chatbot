<?php

namespace App\Controllers;

use App\Core\Flash;
use Imagick;
use PDO;
use Exception;
use PDOException;
use Spatie\PdfToText\Pdf;
use App\Controllers\MessagesController;
use \ImagickException;

class DocumentsController extends Controller
{
    public function index () : void {
        $messages = new MessagesController();
        $documents = $messages->convertDocumentUploads();

        $this->renderAdminView('documents/index', ['documents' => $documents]);
    }

    public static function allDocuments() {
        $stmt = self::pdo()->prepare("SELECT * FROM documents");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function upload () : void {
        $files = $_FILES ?? array();
        $id = $_POST['product_id'] ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if ( empty( $files ) ||
            empty( $id ) ||
            empty( $csrf) ||
            $csrf !== $_SESSION['csrf']
        ) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        }

        if ( $_FILES['document']['error'] === UPLOAD_ERR_OK ) {
            $this->fileUpload($_FILES);
        }
        else {
            Flash::set('error', 'There is a problem with the file you are uploading: ' . $_FILES['document']['error']);
        }
        if ( $this->dbInsert(basename($_FILES['document']['name']), $_POST['product_id']) ) {
            Flash::set('success', 'Document uploaded successfully');
        }

        header("location: {$_SERVER['HTTP_REFERER']}");
    }

    public function fileUpload ($files) : void {
        try {
            $uploadDir = __DIR__ . '/../../public/uploads/';
            $uploadFile = $uploadDir . basename($_FILES['document']['name']);
            move_uploaded_file($_FILES['document']['tmp_name'], $uploadFile);
        }
        catch (Exception $e) {
            Flash::set( 'error', 'Document upload: ' . $e->getMessage() );
        }
    }

    public function dbInsert(string $filename, int $product_id) : bool {
        try {
            $stmt = $this->pdo()->prepare("INSERT INTO documents (document, product) VALUES (:filename, :product_id)");
            $stmt->bindParam(':filename', $filename);
            $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        }
        catch (PDOException $e) {
            Flash::set( 'error', 'Documents database insert error: ' . $e->getMessage() );
            return false;
        }
    }

    /**
     * @throws Exception
     */
    public function extractTextFromPDF($filePath) {
        // only needed on local machine
        $binary = 'C:\\xampp\\htdocs\\ai\\bin\\pdftotext.exe';
        if ( !file_exists($binary) ) {
            die('Binary not found');
        }

        $text = (new Pdf($binary))
            ->setPdf($filePath)
            ->text();

        return $text;
    }

    /**
     * @throws ImagickException
     */
    public function extractTextFromPdfWithOCR($filePath ) {
        $tesseractPath = '"C:\\Program Files\\Tesseract-OCR\\tesseract.exe"';
        $pages = (int) $this->getPdfPageCount( $filePath );
        for ( $i = 0; $i < $pages; $i++ ) {
            $imagick = new Imagick();
            $imagick->setResolution(300,300);
            $imagick->readImage( $filePath . "[{$i}]");
            $imagick->setImageFormat('png');
            $imagick->writeImage( $filePath . "[{$i}]");
            $imagick->clear();

            $outputText = '/tmp/output';
            shell_exec("tesseract {$filePath}[{$i}] {$outputText}");
        }
    }

    /**
     * @throws ImagickException
     */
    private function getPdfPageCount($pdfPath) : int {
        $imagick = new Imagick();
        $imagick->pingImage( $pdfPath );
        return $imagick->getNumberImages();
    }

}