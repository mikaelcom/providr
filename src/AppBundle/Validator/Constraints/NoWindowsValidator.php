<?php
namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Constraint;

class NoWindowsValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if (empty($value) || ! is_string($value)) {
            return;
        }
        if (substr($value, - 4) === 'asmx' || substr($value, - 3) === 'svc') {
            $this->context->buildViolation($constraint->description)->addViolation();
        } elseif (stripos($value, '.asmx?op=') || stripos($value, '.svc?op=')) {
            $this->context->buildViolation($constraint->operation)->addViolation();
        }
    }
}
