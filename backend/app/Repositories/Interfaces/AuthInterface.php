<?php

namespace App\Repositories\Interfaces;

interface AuthInterface
{
    public function register(array $data);
    public function login(array $data);
    public function logout();
}
