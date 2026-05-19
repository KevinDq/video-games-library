<?php

class AuthMiddleware
{
    public function handle()
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit();
        }
    }
}