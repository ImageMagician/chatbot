<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Core\Flash;
use Exception;

class SystemPromptsController extends Controller
{

    public function store() : void {
        $message = $_POST['message'] ?? '';
        $csrf    = $_POST['csrf'] ?? '';

        if (empty($message) || empty($csrf) || $csrf !== $_SESSION['csrf']) {
            Flash::set('error', 'Invalid message or CSRF token.');
            header('location: /admin');
            exit;
        }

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

    // Subordinate to edit()
    private function updateGeneralMessage($id, $column, $value) : bool {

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

    public function delete($id) : void {
        $id = (int) $id ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if ( empty( $id ) || ( empty( $csrf ) || $csrf !== $_SESSION['csrf'] ) ) {
            Flash::set('error', 'Missing information to delete message.');
        }
        else {
            try {
                $stmt = $this->pdo()->prepare("DELETE FROM `general_messages` WHERE `id` = :id");
                $stmt->bindValue(':id', $id);
                $stmt->execute();
                Flash::set('success','Message deleted');
            }
            catch(Exception $e) {
                Flash::set('error', 'There was an error deleting the system message: ' . $e->getMessage());
            }
        }
        header('location: /admin');
    }

}