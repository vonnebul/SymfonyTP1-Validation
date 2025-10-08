<?php

namespace App\Service;

use App\Dto\UserDto;
use App\Entity\User;
use App\Mapper\UserMapper;
use Doctrine\ORM\EntityManagerInterface;

class UserRegistrationService
{
    public function __construct(
        private readonly UserMapper $userMapper,
        private readonly EntityManagerInterface $em
    ) {
    }

    public function registerUser(UserDto $userDto): User
    {
        $user = $this->userMapper->toEntity($userDto);

        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}