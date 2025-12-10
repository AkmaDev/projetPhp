<?php
namespace App\Controllers;

use App\Core\Render;
use App\Models\User as UserModel;

class User
{
    private function checkAuth() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
    
    //  LISTE 
    public function index(): void
    {
        $this->checkAuth();
        
        $userModel = new UserModel();
        $users = $userModel->getAll();
        
        $render = new Render("admin/users", "backoffice");
        $render->assign("users", json_encode($users));
        $render->render();
    }
    
    //  CREATE 
    public function create(): void
    {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstname = $_POST['firstname'] ?? '';
            $lastname = $_POST['lastname'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $userModel = new UserModel();
            $userModel->create($firstname, $lastname, $email, $password, '');
            
            header('Location: /admin/users');
            exit;
        }
        
        $render = new Render("admin/users-create", "backoffice");
        $render->render();
    }
    
    // EDIT 
    public function edit(): void
    {
        $this->checkAuth();
        
        $id = $_GET['id'] ?? 0;
        $userModel = new UserModel();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstname = $_POST['firstname'] ?? '';
            $lastname = $_POST['lastname'] ?? '';
            $email = $_POST['email'] ?? '';
            
            $userModel->update($id, $firstname, $lastname, $email);
            header('Location: /admin/users');
            exit;
        }
        
        $user = $userModel->findById($id);
        
        $render = new Render("admin/users-edit", "backoffice");
        $render->assign("user", json_encode($user));
        $render->render();
    }

//  DELETE 
    public function delete(): void
    {
        $this->checkAuth(); // session_start est déjà là

        $id = $_GET['id'] ?? 0;
        $userModel = new UserModel();
        $userModel->delete($id);

        // Vérifier s'il reste au moins 1 utilisateur
        $remainingUsers = $userModel->getAll();

        if (count($remainingUsers) === 0) {

            // Plus aucun user → déconnexion forcée
            session_destroy();

            header('Location: /login');
            exit;
        }

        header('Location: /admin/users');
        exit;
    }

}