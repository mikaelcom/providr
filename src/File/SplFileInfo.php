<?php

namespace App\File;

use Symfony\Component\Finder\SplFileInfo as SplFileInfoBase;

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
     * Override method to get humanized value.
     *
     * @param bool $humanized
     *
     * @return string
     */
    public function getSize($humanized = false)
    {
        return parent::getSize();
    }
}
