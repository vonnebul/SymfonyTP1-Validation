<?php
namespace App\Validator;
use Symfony\Component\Validator\Constraint;
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class NotPassword extends Constraint
{
    public string $message = 'Le mot de passe ne doit pas contenir le mot "password".';
    public function validatedBy(): string
    {
        return NotPasswordValidator::class;
    }
}