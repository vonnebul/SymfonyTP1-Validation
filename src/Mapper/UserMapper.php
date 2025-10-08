<?php

namespace App\Mapper;

use App\Dto\UserDto;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserMapper 
{

    public function toEntity(UserDto $userDto): User
    {
        $user = new User();
        
        $user->setEmail($userDto->email);
        $user->setDateOfBirth($userDto->dateOfBirth);
        $user->setPassword($userDto->password);

        return $user;
    }
}