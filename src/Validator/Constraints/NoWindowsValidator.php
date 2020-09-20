<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class NoWindowsValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if (empty($value) || !is_string($value)) {
            return;
        }
        if ('asmx' === substr($value, -4) || 'svc' === substr($value, -3)) {
            $this->context->buildViolation($constraint->description)->addViolation();
        } elseif (stripos($value, '.asmx?op=') || stripos($value, '.svc?op=')) {
            $this->context->buildViolation($constraint->operation)->addViolation();
        }
    }
}
