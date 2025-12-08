<?php
namespace App\Controllers;

use App\Core\Render;
use App\Models\Page;

class Base
{

    public function index(): void
    {
        // $lastname = "SKRZYPCZYK";

        // $render = new Render("home", "frontoffice");
        // $render->assign("lastname", $lastname);
        // $render->assign("pseudo", "Prof");
        // $render->render();


        $pageModel = new Page();
        $pages = $pageModel->getPublished();
        
        $render = new Render("home", "frontoffice");
        $render->assign("pages", json_encode($pages));
        $render->render();
    }



    public function contact(): void
    {
        // echo "Base contact";

        $render = new Render("contact", "frontoffice");
        $render->render();
    }


    public function portfolio(): void
    {
        // echo "Base portfolio";

        $render = new Render("portfolio", "frontoffice");
        $render->render();
    }

}