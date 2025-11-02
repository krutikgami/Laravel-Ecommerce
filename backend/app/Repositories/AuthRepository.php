<?php

namespace App\Repositories;
use App\Models\User;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\AuthInterface;
use Illuminate\Support\Facades\Hash;

class AuthRepository extends BaseRepository implements AuthInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function register(array $data)
    {
        return $this->create($data);
    }

    public function login(array $data)
    {
        $user = $this->model->where('email', $data['email'])->first();
        if ($user && Hash::check($data['password'], $user->password)) {
            return $user;
        }
        return null;
    }

    public function logout()
    {
        return true; 
    }
    
}