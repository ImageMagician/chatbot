<?php

require (__DIR__ . '/../vendor/autoload.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Random\RandomException;

class Users
{
    private DBConnect $conn;
    private PDO|string $pdo;
    public function __construct() {
        $this->includes();
        $this->conn = new DBConnect();
        $this->pdo = $this->conn->pdo();
    }

    public function getUsers() : ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM `users`");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSingleUser(string $email) : array|bool {
        $stmt = $this->pdo->prepare("SELECT * FROM `users` WHERE `email` = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @throws RandomException
     */
    public function userLogin(array $login ) : bool {
        $user = $this->getSingleUser($login['email']);
        if (empty($user)) {
            return false;
        }
        if (!password_verify($login['password'], $user['password'])) {
            return false;
        }

        $_SESSION['admin_id'] = $user['id'];
        $token = bin2hex(random_bytes(64));

        $stmt = $this->pdo->prepare("INSERT INTO `user_login_tokens` (`user_id`, `token`) VALUES (:id, :token) on duplicate key update `token` = :token");
        $stmt->execute(['id' => $_SESSION['admin_id'], 'token' => $token]);

        setcookie('lefaqadmin', $token, time() + (86400 * 30), "/");

        return true;
    }

    /**
     * @throws RandomException
     * @throws Exception
     */
    public function createUser(string $first_name, string $last_name, string $email) : bool|array {
        if (empty($first_name) || empty($last_name) || empty($email) ) {
            return false;
        }

        // Check against current users
        $checkCurrentUserEmails = $this->getSingleUser($email);
        if (!empty($checkCurrentUserEmails)) {
            return false;
        }

        $user['first_name'] = filter_var($first_name);
        $user['last_name'] = filter_var($last_name);
        $user['email'] = filter_var($email, FILTER_SANITIZE_EMAIL);
        $user['token'] = bin2hex(random_bytes(64));

        // Insert new user into DB and return the user
        try {
            $stmt = $this->pdo->prepare("INSERT INTO `users` (`email`,`first_name`, `last_name`) VALUES (:email, :first_name, :last_name)");
            $stmt->bindParam(':email', $user['email']);
            $stmt->bindParam(':first_name', $user['first_name']);
            $stmt->bindParam(':last_name', $user['last_name']);
            $stmt->execute();
            $lastInsertId = $this->pdo->lastInsertId();
        }
        catch(PDOException $e) {
            return "Insert new user: " . $e->getMessage();
        }

        //insert token into user_email_verification db table
        try {
            $stmt = $this->pdo->prepare("INSERT INTO `user_email_verification` (`user_id`, `token`) VALUES (:user_id, :token)");
            $stmt->bindParam(':user_id', $lastInsertId);
            $stmt->bindParam(':token', $user['token']);
            $stmt->execute();
        }
        catch(PDOException $e) {
            return "Insert email token: " . $e->getMessage();
        }

        $this->sendEmailVerification($user);
        return true;
    }

    /**
     * @throws Exception
     */
    public function sendEmailVerification($user) :bool {
        $stmt = $this->pdo->prepare("SELECT * FROM `api_key` WHERE `name` != :name");
        $stmt->execute(['name' => 'openai']);
        $mailInfo = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $http_query = http_build_query(['token'=>$user['token'], 'email'=>$user['email']]);

        $smtp = [];
        foreach ($mailInfo as $mail) {
            $smtp[$mail['name']] = filter_var($mail['api_key']);
        }

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = $smtp['SmtpHost'];
            $mail->SMTPAuth = true;
            $mail->Username = $smtp['SmtpUsername'];
            $mail->Password = $smtp['SmtpPassword'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('no-reply@lionenergy.com', 'Lion Energy');
            $mail->addAddress($user['email']);
            $mail->isHTML();
            $mail->Subject = 'Verify your email address';
            $mail->Body = "<p>An admin account has been created for you at <strong><a href='https://faq.lionenergy.com/admin'>faq.lionenergy.com</a></strong>. To verify your email address and create a password, click on the link below.</p>".
                "<p><a href='https://faq.lionenergy.com/admin/verify.php?$http_query'>https://faq.lionenergy.com/admin/verify.php?$http_query</a></p>" .
                "<p>If you have any questions or problems, please email: <a href='mailto:mark.larson@lionenergy.com'>mark.larson@lionenergy.com</a>.</p>"
            ;
            $mail->send();
            return true;
        }
        catch(PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function userEmailVerification($email, $token) : array|string {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM `user_email_verification` as v
                                                LEFT JOIN users as u on u.id = v.user_id
                                                WHERE u.email = :email AND v.token = :token");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch(PDOException $e) {
            return 'No user: ' . $e->getMessage();
        }
    }

    public function updateUser($user, $id) : bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE `users` SET `first_name` = :first_name, `last_name` = :last_name, `password` = :password WHERE `email` = :email AND `id` = :id");
            $stmt->bindParam(':first_name', $user['first_name']);
            $stmt->bindParam(':last_name', $user['last_name']);
            $stmt->bindParam(':password', $user['password']);
            $stmt->bindParam(':email', $user['email']);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }
        catch(PDOException $e) {
            $_SESSION['error'] = "Update user failed: " . $e->getMessage();
            return false;
        }
        return true;
    }

    public function deleteEmailVerification($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM `user_email_verification` where user_id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }
        catch(PDOException $e) {
            $_SESSION['error'] = "Delete user failed: " . $e->getMessage();
            return false;
        }
        return true;
    }

    public function verifyAdminLogin($admin_id, $token) : bool {
        $stmt = $this->pdo->prepare("SELECT * FROM `user_login_tokens` WHERE `user_id` = :admin_id AND `token` = :token");
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$result) {
            return false;
        }
        return true;
    }

    private function includes() : void {
        require_once (__DIR__ . '/dbconnect.php');
    }
}