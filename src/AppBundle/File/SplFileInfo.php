<?php

namespace AppBundle\File;

use Symfony\Component\Finder\SplFileInfo as SplFileInfoBase;
use Coduo\PHPHumanizer\NumberHumanizer;

class SplFileInfo extends SplFileInfoBase
{
    /**
     * @var string
     */
    protected $content;
    /**
     * @return string
     */
    public function getContent()
    {
        if (!isset($this->content)) {
            $this->content = $this->getContents();
        }
        return $this->content;
    }
    /**
     * @return int
     */
    public function getLines()
    {
        $content = $this->getContent();
        return empty($content) ? 0 : count(explode("\n", $content));
    }
    /**
     * Override method to get humanized value
     * @param string $humanized
     * @return string
     */
    public function getSize($humanized = false)
    {
        $size = parent::getSize();
        if (false && $humanized) {
            die(NumberHumanizer::binarySuffix($size));
        }
        return $size;
    }
}
