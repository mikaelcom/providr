<?php

namespace App\Controller\Admin;

class AdminUserController extends AdminController
{
    public function displayLeftMenu()
    {
        return false;
    }

    public function displaySearch()
    {
        return false;
    }
}
