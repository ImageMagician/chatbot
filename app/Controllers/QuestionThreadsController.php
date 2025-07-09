<?php

namespace App\Controllers;

use App\Controllers\Controller;
use PDO;

class QuestionThreadsController extends Controller
{
    /*
     * Manages the inquiry threads of users.
     * If the first question in $messages (ApiController->proxy) is identical to the first question
     * in the thread column and the ip of that row is the user's IP, update the thread column.
     * Otherwise, insert a new row
     */

    public function index() : void {
        $threads = $this->getAllThreads();

        $this->renderAdminView('threads/index', ['title' => 'Question Threads', 'threads' => $threads]);
    }

    public function getAllThreads() : array {
        $stmt = $this->pdo()->prepare("SELECT * FROM question_threads");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getSingleThread( $data ) : bool|array {
        $stmt = $this->pdo()->prepare("SELECT * FROM question_threads WHERE ip_address = :ip ORDER BY id DESC LIMIT 1");
        $stmt->bindParam(':ip', $_SESSION['ip_address'], PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ( !empty( $row ) ) {
            $decodedRow = json_decode( $row['thread'], true );
            if ( $data[0]['content'] == $decodedRow[0]['content'] ) {
                return $row;
            }
            else {
                return false;
            }
        }
        else {
            return false;
        }
    }

    public function store( $data ) : void {
        var_dump( $data );
        // do not save question thread if it is from any IP addresses on the blocklist
        $blocklist = $this->blocklist();
        $remote_addr = $_SERVER['REMOTE_ADDR'];
        if ( in_array( $remote_addr, $blocklist ) ) return;

        // Shift to remove the system prompt
        array_shift( $data );

        // Check for existing thread with same IP and first question
        $thread = $this->getSingleThread( $data );

        $data = json_encode( $data );

        if ( empty( $thread ) ) {
            $stmt = $this->pdo()->prepare("INSERT INTO question_threads ( ip_address, thread ) VALUES ( :ip, :thread )");
            $stmt->bindParam( ':ip', $_SESSION['ip_address'], PDO::PARAM_STR );
            $stmt->bindParam( ':thread', $data );
        }
        else {
            $stmt = $this->pdo()->prepare( "UPDATE question_threads SET thread = :thread WHERE id = :id" );
            $stmt->bindParam( ':thread', $data );
            $stmt->bindParam( ':id', $thread['id'], PDO::PARAM_INT );
        }
        $stmt->execute();
    }

    private function blocklist() {
        $stmt = $this->pdo()->prepare("SELECT ip_address FROM threads_blocklist");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

}