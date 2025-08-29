<?php

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class EloquentUserRepository implements UserRepositoryInterface{
    public function findUserById(int $id){
        $user = User::find($id);
        return $user;
    }

    public function findUserByEmail(string $email){
        $user = User::where('email', $email)->first();
        return $user;
    }

    public function createUser(array $data){
        $user = User::create($data);
        return $user;
    }
}