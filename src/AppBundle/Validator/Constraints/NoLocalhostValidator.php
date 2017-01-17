<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Constraint;

class NoLocalhostValidator extends ConstraintValidator
{
    public $localhosts = array(
        '192.168',
        '127.0.0.1',
        'localhost',
        '224.0.0.0',
    );
    public function validate($value, Constraint $constraint)
    {
        if (empty($value) || !is_string($value)) {
            return;
        }
        foreach ($this->localhosts as $localhost) {
            if (strpos($value, 'https://' . $localhost) === 0 || strpos($value, 'http://' . $localhost) === 0) {
                $this->context->buildViolation($constraint->message)->addViolation();
                break;
            }
        }
    }
}
