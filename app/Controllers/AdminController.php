<?php

namespace App\Controllers;

use PDO;
use PDOException;
use Random\RandomException;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use App\Core\Flash;

class AdminController extends Controller
{
    // Routes
    /**
     * @throws RandomException
     */
    public function index() : void {
        $_SESSION['csrf'] = Controller::generateToken();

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
        ]);
    }

    public function login() : void {
        $_SESSION['csrf'] = Controller::generateToken();
        $this->renderAdminView('login', ['title' => "Admin Login"]);
    }

    public function forgot() : void {
        $_SESSION['csrf'] = Controller::generateToken();
        $this->renderAdminView('forgotPassword', ['title'=> "Forgot Password"]);
    }

    public function verify() : void {
        $email = $_GET['email'] ?? '';
        $token = $_GET['token'] ?? '';
        $user = array();

        $_SESSION['csrf'] = Controller::generateToken();

        if (empty($email) || empty($token)) {
            Flash::set('error', 'Account verification information does not match our records. Please check with the site administrator.');
            header("location:/admin/login");
            exit;
        }

        // Pull user from database
        try {
            $user = $this->getSingleUser($email);
        }
        catch (PDOException $e) {
            Flash::set('Error pulling admin user from the database: ', $e->getMessage());
            header('location:/admin/login');
            exit;
        }

        // Check validation token
        $count = 0;
        try {
            $stmt = $this->pdo()->prepare("SELECT count(*) as count FROM user_email_verification WHERE token = :token AND user_id = :user_id LIMIT 1");
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':user_id', $user['id']);
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        }
        catch (PDOException $e) {
            Flash::set('Error checking the validation token: ', $e->getMessage());
            header('location:/admin/login');
            exit;
        }


        if ( $count === 0 ) {
            Flash::set('error', 'The validation token does not match our records. Please contact the site administrator for assistance.');
            header('location:/admin/login');
            exit;
        }

        $this->renderAdminView('verify', ['title'=> "Admin Verification", 'user' => $user]);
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

    public function users() : void {
        $users = $this->getAllUsers();
        $csrf = $this::generateToken();
        $_SESSION['csrf'] = $csrf;

        $this->renderAdminView('users', ['title' => 'Admin Users', 'users' => $users, 'csrf' => $csrf]);
    }


    /*
     * METHODS
     */

    public function passwordResetProcess() : void {

        $email            = $_POST['email'] ?? '';
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $csrf             = $_POST['csrf'] ?? '';
        $token             = $_GET['token'] ?? '';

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

        // Update the user's password
        $stmt = $this->pdo()->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));
        $stmt->bindValue(':id', $user['id']);
        $stmt->execute();

        // Remove temp token
        $stmt = $this->pdo()->prepare("DELETE FROM user_email_verification WHERE user_id = :user_id");
        $stmt->bindValue(':user_id', $user['id']);
        $stmt->execute();

        Flash::set('success','Your password has been changed. Please log in.');
        header('Location: /admin/login');
    }


    public function passwordResetEmail() : void {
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
        $msg .= '<p><a href="https://' . $uri . '">' . $uri . '</a></p>';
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
     * @throws RandomException
     */
    public function newUserNotification(array $user) : void {
        $token = Controller::generateToken();
        $http_query = http_build_query(['token'=>$token, 'email'=>$user['email']]);

        $subject = 'Verify your email address';
        $msg = "<p>An admin account has been created for you at <strong><a href='https://chat.lionenergy.com/admin'>chat.lionenergy.com/admin</a></strong>. To verify your email address and create a password, click on the link below.</p>".
        "<p><a href='//" . $_SERVER['SERVER_NAME'] . "/admin/verify?" . $http_query . "'>https://chat.lionenergy.com/admin/verify?" . $http_query . "</a></p>" .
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
    public function userLogin() : void {

        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $csrf     = $_POST['csrf'] ?? '';

        // Check for empty fields
        if ( empty( $password ) || empty( $csrf ) || $csrf !== $_SESSION['csrf'] ) {
            Flash::set('error', 'Invalid Login');
            header('location:/admin/login');
            exit;
        }

        // Check if user exists
        $user = $this->getSingleUser($email);
        if ( empty( $user ) ) {
            Flash::set( 'error','User not found.' );
            header( 'location:/admin/login' );
            exit;
        }

        // Validate password
        if ( !password_verify( $password, $user['password'] ) ) {
            Flash::set( 'error', "Email and/or password do not match our database.");
            header('location:/admin/login')
            ;
            exit;
        }

        // Set user session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' > $email
        ];

        Flash::set('success','You are now logged in.');

        header('location: /admin');
    }

    public function userLogout() : void {
        unset($_SESSION['user']);
        header("location: /admin/login");
        exit;
    }

    /**
     * @throws RandomException
     */
    public function addNewUser() {
        $firstName = $_POST['firstName'] ?? '';
        $lastName = $_POST['lastName'] ?? '';
        $email = $_POST['email'] ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if (empty($email) || empty($firstName) || empty($lastName) || empty($csrf) || $csrf !== $_SESSION['csrf']) {
            Flash::set('error','Please make sure all fields are filled out.');
            header('location:/admin/users');
            exit;
        }

        $userCheck = $this->getSingleUser($email);
        if (!empty($userCheck)) {
            Flash::set('error','The email account ' . $email . ' is already registered.');
            header('location:/admin/users');
            exit;
        }

        try {
            $stmt = $this->pdo()->prepare('INSERT INTO `users` (first_name, last_name, email) VALUES (:firstName, :lastName, :email)');
            $stmt->bindParam(':firstName', $firstName);
            $stmt->bindParam(':lastName', $lastName);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            Flash::set('success', 'New user has been created.');
        }
        catch (PDOException $e) {
            Flash::set('error','There was an error adding the new user: ' . $e->getMessage());
            header('location:/admin/users');
            exit;
        }

        $user = $this->getSingleUser($email);


        // Check for current token
        try {
            $stmt = $this->pdo()->prepare('SELECT * FROM `user_email_verification` WHERE `user_id` = :id');
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();
            $existingToken = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            Flash::set('error','There was an error checking for current user validation token: ' . $e->getMessage());
            header('location:/admin/users');
            exit;
        }

        if (empty($count)) {
            $token = $this->generateToken();
            try {
                $stmt = $this->pdo()->prepare('INSERT INTO `user_email_verification` (user_id, token) VALUES (:user_id, :token)');
                $stmt->bindParam(':user_id', $user['id']);
                $stmt->bindParam(':token', $token);
                $stmt->execute();
            }
            catch (PDOException $e) {
                Flash::set('error','There was an error adding the email verification token to the database: ' . $e->getMessage());
                header('location:/admin/users');
                exit;
            }
        }
        else {
            $token = $existingToken;
        }

        $verificationLink = http_build_query(['token'=>$token, 'email'=>$user['email']]);
        $verifyUrl = $_SERVER['SERVER_NAME'] . '/admin/verify?' . $verificationLink;

        $subject = "New user registered";
        $msg  = '<p>You have been added as an admin on Lion Energy\'s AI Chat portal.</p>';
        $msg .= '<p>Click here to set your password and log in:</p>';
        $msg .= '<a href="https://' . $verifyUrl . '">' . $verifyUrl  . '</a>.</p>';
        $msg .= '<p>If you have any questions, contact <a href="mailto:mark.larson@lionenergy.com">mark.larson@lionenergy.com</a>.</p>';
        $this->sendEmailVerification($user, $subject, $msg);

        header('location:/admin/users');
    }

    public function deleteUser() : void {
        $id = $_POST['id'] ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if (empty($id) || empty($csrf) || $csrf !== $_SESSION['csrf']) {
            Flash::set('error','Please make sure all fields are filled out.');
            header('location:/admin/users');
            exit;
        }

        try {
            $stmt = $this->pdo()->prepare('DELETE FROM `users` WHERE `id` = :id');
            $stmt->execute(['id' => $id]);
            Flash::set('success','User has been deleted.');
        }
        catch (PDOException $e) {
            Flash::set('The user could not be deleted: ',$e->getMessage());
        }
        header('location:/admin/users');
    }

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