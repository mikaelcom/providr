<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\Exception\InvalidArgumentException;
use Symfony\Component\Form\Exception\UnexpectedTypeException;
use Symfony\Component\Form\FormBuilder as BaseFormBuilder;
use Symfony\Component\Form\FormFactoryInterface;

class FormBuilder extends BaseFormBuilder
{
    private $innerName;

    public function __construct(?string $name, ?string $dataClass, EventDispatcherInterface $dispatcher, FormFactoryInterface $factory, array $options = [])
    {
        parent::__construct(md5($name), $dataClass, $dispatcher, $factory, $options);

        static::validateName($name);

        $this->innerName = $name;
    }

    public function getName(): string
    {
        return $this->innerName;
    }

    /**
     * Validates whether the given variable is a valid form name.
     *
     * @param string|int|null $name The tested form name
     *
     * @throws UnexpectedTypeException  if the name is not a string or an integer
     * @throws InvalidArgumentException if the name contains invalid characters
     */
    public static function validateName($name)
    {
        if (null !== $name && !\is_string($name) && !\is_int($name)) {
            throw new UnexpectedTypeException($name, 'string, integer or null');
        }

        if (!static::isValidName($name)) {
            throw new InvalidArgumentException(sprintf('The name "%s" contains illegal characters. Names should start with a letter, digit or underscore and only contain letters, digits, numbers, underscores ("_"), hyphens ("-") and colons (":").', $name));
        }
    }

    public static function isValidName(?string $name): bool
    {
        return '' === $name || null === $name || preg_match('/^[\p{L}\p{N}_][\p{L}\p{N}_\-:]*$/Du', $name);
    }
}
