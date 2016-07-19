<?php
namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Constraint;

class XmlValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if (empty($value)) {
            return;
        }
        $xml = new \DOMDocument('1.0', 'UTF-8');
        try {
            $xml->loadXML($value);
        } catch (\Exception $e) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('%error%', $e->getMessage())
                ->addViolation();
        }
    }
}
