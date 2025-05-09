<?php

namespace App\Controllers;

use PDO;
use Random\RandomException;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use App\Core\Flash;
use JetBrains\PhpStorm\NoReturn;
use App\Controllers\MessagesController;
use App\Controllers\CategoriesController;

class AdminController extends Controller
{
    // Routes
    public function index() : void {
        $users = $this->getAllUsers();

        $system_messages = new MessagesController();
        $general_messages = $system_messages->getGeneralMessages();
        $categories = CategoriesController::getCategories();
        $products = $system_messages->getProducts();
        $discontinued = $system_messages->getDiscontinuedProducts();
        $this->renderAdminView('index', [
            'title' => "Admin Portal",
            'general_messages' => $general_messages,
            'categories' => $categories,
            'products' => $products,
            'discontinued' => $discontinued,
            'users' => $users,
        ]);
    }

    public function login() : void {
        $this->renderAdminView('login',['title' => "Admin Login"]);
    }

    public function forgot() : void {
        $this->renderAdminView('forgotPassword', ['title'=> "Forgot Password"]);
    }

    public function resetPasswordForm() : void {
        $email = $_GET['email'] ?? '';
        $token = $_GET['token'] ?? '';
        if (empty($email) || empty($token)) {
            Flash::set('error','There are missing parameters.');
            header('Location: /admin/forgot');
            exit;
        }
        $this->renderAdminView('resetPassword', ['title' => 'Reset Password', 'email' => $email, 'token' => $token]);
    }

    #[NoReturn] public function passwordResetProcess() : void {
        $email            = $_POST['email'] ?? '';
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $csrf             = $_POST['csrf'] ?? '';
        $_SESSION['csrf'] = $_SESSION['csrf'] ?? '';
        $token            = $_POST['token'] ?? '';

        $err = false;

        if (empty($email) || empty($password) || empty($confirm_password || $csrf !== $_SESSION['csrf'])) {
            Flash::set('error','Please make sure all fields are filled out.');
            $err = true;
        }
        elseif ($password !== $confirm_password) {
            Flash::set('error','The passwords do not match.');
            $err = true;
        }

        $user = $this->getSingleUser($email);
        if (!$user) {
            Flash::set('error','User not found.');
            $err = true;
        }

        if ($err) {
            Flash::set('password',$password);
            Flash::set('confirm_password',$confirm_password);

            $http_query = http_build_query(['email' => $email, 'token' => $token]);
            header('Location: /admin/reset?' . $http_query);
            exit;
        }

        $stmt = $this->pdo()->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));
        $stmt->bindValue(':id', $user['id']);

        Flash::set('success','Your password has been changed. Please log in.');
        header('Location: /admin/login');
    }


    /**
     * @throws RandomException
     * @throws Exception
     */
    #[NoReturn] public function passwordResetEmail() : void {
        $email = $_POST['email'] ?? '';
        $csrf = $_POST['csrf'] ?? '';
        $_SESSION['csrf'] = $_SESSION['csrf'] ?? '';

        if (empty($email) || empty($csrf) || $csrf !== $_SESSION['csrf']) {
            header('location:/admin/forgot');
            exit;
        }

        $user = $this->getSingleUser($email);
        $token = $this->generateToken();

        $http_query = http_build_query(['token'=>$token, 'email'=>$user['email']]);
        $uri = $_SERVER['SERVER_NAME'] . '/admin/reset?' . $http_query;

        $subject = "Password Reset";
        $msg  = '<p>You have requested to reset your password for <strong>' . $_SERVER['SERVER_NAME'] . '</strong>. Follow this link to verify your account and set a new password.</p>';
        $msg .= '<p><a href="//' . $uri . '">' . $uri . '</a></p>';
        $msg .= '<p>If you did not request a password reset, please ignore this email.</p>';

        if ( $this->sendEmailVerification($user, $subject, $msg) ) {
            Flash::set('success','An email to reset your password has been sent.');
            header('location:/admin/login');
        }
        else {
            Flash::set('error','There was an error sending email.');
            header('location:/admin/forgot');
        }
    }

    /**
     * @throws Exception
     * @throws RandomException
     */
    public function newUserNotification(array $user) : void {
        $token = $this->generateToken();
        $http_query = http_build_query(['token'=>$token, 'email'=>$user['email']]);

        $subject = 'Verify your email address';
        $msg = "<p>An admin account has been created for you at <strong><a href='https://chat.lionenergy.com/admin'>chat.lionenergy.com/admin</a></strong>. To verify your email address and create a password, click on the link below.</p>".
        "<p><a href='//" . $_SERVER['SERVER_NAME'] . "/admin/verify.php?" . $http_query . "'>https://chat.lionenergy.com/admin/verify.php?" . $http_query . "</a></p>" .
        "<p>If you have any questions or problems, please email: <a href='mailto:mark.larson@lionenergy.com'>mark.larson@lionenergy.com</a>.</p>";

        $this->sendEmailVerification($user, $subject, $msg);
    }

    // Functions

    private function getAllUsers() : ?array {
        $stmt = $this->pdo()->prepare("SELECT * FROM `users`");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSingleUser(string $email) : array|bool {
        $stmt = $this->pdo()->prepare("SELECT * FROM `users` WHERE `email` = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @throws RandomException
     */
    #[NoReturn] public function userLogin() : void {

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $csrf = $_POST['csrf'] ?? '';
        $_SESSION['csrf'] = $_SESSION['csrf'] ?? '';

        $user = $this->getSingleUser($email);

        if (!$user && !password_verify($password, $user['password']) && $csrf === $_SESSION['csrf']) {
            Flash::set('error', 'Invalid Login');
            header('location:/admin/login');
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' > $email
        ];
        Flash::set('success','you are now logged in');

        $token = $this->generateToken();

//        $stmt = $this->pdo->prepare("INSERT INTO `user_login_tokens` (`user_id`, `token`) VALUES (:id, :token) on duplicate key update `token` = :token");
//        $stmt->execute(['id' => $_SESSION['admin_id'], 'token' => $token]);
//
//        setcookie('lefaqadmin', $token, time() + (86400 * 30), "/");

        header('location: /admin');
    }

    #[NoReturn] public function userLogout() : void {
        unset($_SESSION['user']);
        header("location: /admin/login");
        exit;
    }


    /**
     * @throws Exception
     */
    public function sendEmailVerification($user, $subject, $msg) :bool {
        // Get smtp credentials
        $stmt = $this->pdo()->prepare("SELECT * FROM `api_key` WHERE `name` like :name");
        $stmt->execute(['name' => 'Smtp%']);
        $mailInfo = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($mailInfo as $mail) {
            ${$mail['name']} = $mail['api_key'];
        }

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = $SmtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $SmtpUsername;
            $mail->Password = $SmtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom($SmtpFrom, $SmtpFromName);
            $mail->addAddress($user['email']);
            $mail->isHTML();
            $mail->Subject = $subject;
            $mail->Body = $msg;
            ;
            $mail->send();
            return true;
        }
        catch (Exception $e) {
            echo $e->getMessage();
            return false;
        }
    }
}