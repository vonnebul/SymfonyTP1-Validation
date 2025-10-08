<?php
namespace App\Validator;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
class NotPasswordValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (null === $value || '' === $value) { return; }
        if (str_contains(strtolower($value), 'password')) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}