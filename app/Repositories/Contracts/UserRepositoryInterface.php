<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface{
    public function findUserById(int $id);
    public function findUserByEmail(string $email);
    public function createUser(array $data);
}