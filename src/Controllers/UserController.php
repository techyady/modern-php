<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function index()
    {
        require_once __DIR__ . '/../Views/usercreate.php';
    }

    public function save()
    {
    
        $user = new User();
        $user -> create($_POST);

        header('Location: ?action=list');
        exit();
    }

    public function list()
    {
        $user = new User();
        $users = $user->fetch_all();

        require_once __DIR__ . '/../Views/userlist.php';
    }
}
