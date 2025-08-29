<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class LoginUserService{
    public function __construct(private UserRepositoryInterface $userRepository){}

    public function execute($email, $password)
    {
        $user = $this->userRepository->findUserByEmail($email);

        if (!$user) {
        throw new \InvalidArgumentException('Usuário ainda não existe, registre-se!');
        }

        if (!$this->checkPassword($password, $user)) {
            throw new \InvalidArgumentException('Senha incorreta!');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];

    }

    private function checkPassword(string $password, User $user):bool{
        return Hash::check($password, $user->password);
    }

}