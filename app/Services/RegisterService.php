<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Error;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}
    
    public function execute(string $email, string $nome, string $phone, string $password)
    {
       $user = $this->userRepository->findUserByEmail($email);
       if($user){
        throw new Error("Esse usuário já existe");
       }

       if(!$nome){
        throw new Error("O nome é obrigatório");
       }

       $user =  $this->userRepository->createUser([
            'email'=>$email,
            'nome'=>$nome,
            'phone'=>$phone,
            'password'=>$this->hashPassword($password)
       ]);

       $token = $user->createToken('auth_token')->plainTextToken;

       return [
        'token'=>$user,
        'token'=>$token
       ];
       
    }

    private function hashPassword(string $password){
        return Hash::make($password);
    }
}
