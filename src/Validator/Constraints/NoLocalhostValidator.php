<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class NoLocalhostValidator extends ConstraintValidator
{
    public $localhosts = [
        '192.168',
        '127.0.0.1',
        'localhost',
        '224.0.0.0',
    ];

    public function validate($value, Constraint $constraint)
    {
        if (empty($value) || !is_string($value)) {
            return;
        }
        foreach ($this->localhosts as $localhost) {
            if (0 === strpos($value, 'https://'.$localhost) || 0 === strpos($value, 'http://'.$localhost)) {
                $this->context->buildViolation($constraint->message)->addViolation();
                break;
            }
        }
    }
}
