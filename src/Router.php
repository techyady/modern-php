<?php

namespace App;

use App\Controllers\UserController;

class Router
{
    public static function dispatch()
    {


        $action = $_GET['action'] ?? 'index';

        $controller =new UserController();

        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'save':
                $controller->save();
                break;
            case 'list':
                $controller->list();
                break;
            default:
                echo "404 Not Found";
        }
    }
}