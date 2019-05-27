<?php

namespace App\Sitemap;

use DateTime;

class Url
{
    const HIGH_PRIORITY = 1;
    const MEDIUM_PRIORITY = 0.8;
    const DEFAULT_PRIORITY = 0.5;
    const LOW_PRIORITY = 0.3;
    const CHANGE_FREQUENCIES = [
        'always',
        'hourly',
        'daily',
        'weekly',
        'monthly',
        'yearly',
        'never',
    ];
    const FREQUENCY_ALWAYS = 'always';
    const FREQUENCY_HOURLY = 'hourly';
    const FREQUENCY_DAILY = 'daily';
    const FREQUENCY_WEEKLY = 'weekly';
    const FREQUENCY_MONTHLY = 'monthly';
    const FREQUENCY_YEARLY = 'yearly';
    const FREQUENCY_NEVER = 'never';
    /**
     * @var string
     */
    protected $loc;
    /**
     * @var DateTime
     */
    protected $lastmod;
    /**
     * @var string
     */
    protected $changefreq;
    /**
     * @var float
     */
    protected $priority;

    /**
     * @param string   $loc
     * @param DateTime $lastmod
     * @param string   $changefreq
     * @param float    $priority
     */
    public function __construct($loc, DateTime $lastmod = null, $changefreq = null, $priority = null)
    {
        $this->loc = $loc;
        $this->lastmod = $lastmod;
        $this->changefreq = $changefreq ? in_array($changefreq, self::CHANGE_FREQUENCIES) ? $changefreq : null : null;
        $this->priority = $priority >= 0 && $priority <= 1 ? $priority : null;
    }

    /**
     * @return the $loc
     */
    public function getLoc()
    {
        return $this->loc;
    }

    /**
     * @param string $loc
     *
     * @return Url
     */
    public function setLoc($loc)
    {
        $this->loc = $loc;

        return $this;
    }

    /**
     * @return DateTime $lastmod
     */
    public function getLastmod()
    {
        return $this->lastmod;
    }

    /**
     * @param DateTime $lastmod
     *
     * @return Url
     */
    public function setLastmod($lastmod)
    {
        $this->lastmod = $lastmod;

        return $this;
    }

    /**
     * @return the $changefreq
     */
    public function getChangefreq()
    {
        return $this->changefreq;
    }

    /**
     * @param string $changefreq
     *
     * @return Url
     */
    public function setChangefreq($changefreq)
    {
        $this->changefreq = $changefreq;

        return $this;
    }

    /**
     * @return float|null $priority
     */
    public function getPriority()
    {
        return $this->priority;
    }

    /**
     * @param number $priority
     *
     * @return Url
     */
    public function setPriority($priority)
    {
        $this->priority = $priority;

        return $this;
    }
}
