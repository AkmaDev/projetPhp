<?php
namespace App\Controllers;

use App\Core\Render;
use App\Models\User;

class Auth
{
    //  LOGIN 
    public function login(): void
    {   
        session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user['pwd'])) {
                
                if ($user['is_active']) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['username'] = $user['firstname'];
                    
                    header('Location: /admin/users');
                    exit;
                } else {
                    $error = "Veuillez confirmer votre email avant de vous connecter";
                }
            } else {
                $error = "Email ou mot de passe incorrect";
            }
        }
        
        $render = new Render("login", "frontoffice");
        if (isset($error)) {
            $render->assign("error", $error);
        }
        $render->render();
    }



    //  REGISTER 
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstname = $_POST['firstname'] ?? '';
            $lastname = $_POST['lastname'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Générer token de confirmation
            $token = bin2hex(random_bytes(32));
            
            $userModel = new User();
            
            if ($userModel->create($firstname, $lastname, $email, $password, $token)) {
            // Envoyer email de confirmation
            $subject = "Confirmez votre inscription";
            $message = "Cliquez sur ce lien pour confirmer votre compte: \n";
            $message .= "http://localhost:8080/verify?token={$token}";
            $headers = "From: no-reply@example.com\r\n";
            
            if(mail($email, $subject, $message, $headers)){
                $success = "Inscription réussie ! Vérifiez votre email.";
            } else {
                $error = "Échec de l'envoi de l'email. Vérifiez la configuration SMTP.";
            }
        }

        }
        
        $render = new Render("register", "frontoffice");
        if (isset($success)) {
            $render->assign("success", $success);
        }
        if (isset($error)) {
            $render->assign("error", $error);
        }
        $render->render();
    }
    


    // VERIFY EMAIL
    public function verify(): void
    {
        $token = $_GET['token'] ?? '';
        
        $userModel = new User();
        if ($userModel->verify($token)) {
            $message = "Email confirmé avec succès ! Vous pouvez vous connecter.";
        } else {
            $message = "Token invalide ou expiré.";
        }
        
        echo "<h1>$message</h1>";
        echo '<a href="/login">Se connecter</a>';
    }




    //  LOGOUT
    public function logout(): void
    {
        session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
    


    //  FORGOT PASSWORD 
    public function forgotPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user) {
                $token = bin2hex(random_bytes(32));
                $userModel->setResetToken($email, $token);
                
                $subject = "Réinitialiser votre mot de passe";
                $message = "Cliquez sur ce lien pour réinitialiser: \n";
                $message .= "http://localhost:8080/reset-password?token={$token}";
                mail($email, $subject, $message);
            }
            
            $success = "Si cet email existe, un lien a été envoyé.";
        }
        
        $render = new Render("forgot-password", "frontoffice");
        if (isset($success)) {
            $render->assign("success", $success);
        }
        $render->render();
    }
    
    // RESET PASSWORD 

    public function resetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            
            $userModel = new User();
            $user = $userModel->findByResetToken($token);
            
            if ($user) {
                $userModel->updatePassword($user['id'], $password);
                $success = "Mot de passe modifié avec succès !";
            } else {
                $error = "Token invalide ou expiré.";
            }
        }
        
        $render = new Render("reset-password", "frontoffice");
        if (isset($success)) {
            $render->assign("success", $success);
        }
        if (isset($error)) {
            $render->assign("error", $error);
        }
        $render->assign("token", $token);
        $render->render();
    }
}