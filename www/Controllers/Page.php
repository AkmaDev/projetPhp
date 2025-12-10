<?php
namespace App\Controllers;

use App\Core\Render;
use App\Models\Page as PageModel;

class Page
{
    private function checkAuth() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
    
    // ========== AFFICHER PAGE PUBLIQUE ==========
    public function show(): void
    {
        $slug = $_GET['slug'] ?? '';
        
        $pageModel = new PageModel();
        $page = $pageModel->findBySlug($slug);
        
        if (!$page) {
            die("Page non trouvée");
        }
        
        $render = new Render("page-show", "frontoffice");
        $render->assign("page", json_encode($page));
        $render->render();
    }
    
    // ========== LISTE ADMIN ==========
    public function index(): void
    {
        $this->checkAuth();
        
        $pageModel = new PageModel();
        $pages = $pageModel->getAll();
        
        $render = new Render("admin/pages", "backoffice");
        $render->assign("pages", json_encode($pages));
        $render->render();
    }
    
    // ========== CREATE ==========
    public function create(): void
    {
        $this->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $status = $_POST['status'] ?? 'draft';
            
            $pageModel = new PageModel();
            $pageModel->create($title, $slug, $content, $status);
            
            header('Location: /admin/pages');
            exit;
        }
        
        $render = new Render("admin/page-create", "backoffice");
        $render->render();
    }
    
    // ========== EDIT ==========
    public function edit(): void
    {
        $this->checkAuth();

        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: /admin/pages');
            exit;
        }

        $id = (int)$_GET['id'];
        $pageModel = new PageModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $status = $_POST['status'] ?? 'draft';

            $pageModel->update($id, $title, $slug, $content, $status);
            header('Location: /admin/pages');
            exit;
        }

        $page = $pageModel->findById($id);

        if (!$page) {
            // La page n’existe pas → retour propre
            header('Location: /admin/pages');
            exit;
        }

        $render = new Render("admin/page-edit", "backoffice");
        $render->assign("page", json_encode($page));
        $render->render();
    }

    
    // ========== DELETE ==========
    public function delete(): void
    {
        $this->checkAuth();
        
        $id = $_GET['id'] ?? 0;
        $pageModel = new PageModel();
        $pageModel->delete($id);
        
        header('Location: /admin/pages');
        exit;
    }
}