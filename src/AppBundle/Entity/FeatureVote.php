<?php

namespace AppBundle\Entity;

class FeatureVote extends Vote
{
    public function __construct()
    {
        $this->setType('feature')->setValue('__feature__');
    }
}
