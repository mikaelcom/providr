<?php

namespace AppBundle\Entity;

class JsonResponse
{
    /**
     * @var bool
     */
    public $error = false;
    /**
     * @var mixed
     */
    public $content;
    /**
     * @param mixed $content
     * @param bool $error
     */
    public function __construct($content, $error = false)
    {
        $this->error = $error;
        $this->content = $content;
    }
}
