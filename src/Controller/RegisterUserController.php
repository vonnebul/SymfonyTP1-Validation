<?php

namespace App\Controller;

use App\Dto\UserDto;
use App\Service\UserRegistrationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class RegisterUserController extends AbstractController
{
    #[Route('/register', name: 'app_register_user', methods: ['POST'])]
    public function __invoke(
        #[MapRequestPayload] UserDto $userDto,
        UserRegistrationService $registrationService 
    ): JsonResponse {
        
        $user = $registrationService->registerUser($userDto);

        return $this->json($user, 201);
    }
}