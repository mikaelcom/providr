<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Constraint;

class AddCommentsValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if (empty($value) || !is_string($value)) {
            return;
        }
        $values = explode("\r\n", $value);
        foreach ($values as $val) {
            if (count(explode(':', $val)) < 2) {
                $this->context->buildViolation($constraint->message)->addViolation();
                break;
            }
        }
    }
}
