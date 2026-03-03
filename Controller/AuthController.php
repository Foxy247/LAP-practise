<?php

namespace Controller;

use Requests\RegisterUserRequest;
use Requests\LoginRequest;
use Model\User;

class AuthController
{
    public static function register($data): array|bool
    {
        $errors = RegisterUserRequest::validate($data);

        if (count($errors) > 0) {
            return $errors;
        }

        $data['password'] = password_hash($data['password'])
    }

    public static function login($data)
}