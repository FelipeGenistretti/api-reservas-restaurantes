<?php

namespace App\Factories;

use App\Services\RegisterService;
use EloquentUserRepository;

class MakeRegisterUserService
{
    public static function make(): RegisterService
    {
        $repository = new EloquentUserRepository();
        return new RegisterService($repository);
    }
}
