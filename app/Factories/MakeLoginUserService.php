<?php

use App\Factories\MakeRegisterUserService;
use App\Services\LoginUserService;

class MakeLoginUserService
{
    public static function make(): LoginUserService
    {
        $repository = new EloquentUserRepository();
        return new LoginUserService($repository);
    }
}