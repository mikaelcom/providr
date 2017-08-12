<?php

namespace AppBundle\Elastic;

use Elastica\Document as EsDocument;

class Document extends EsDocument
{
    /**
     * @return Document
     */
    public function initTimestamp()
    {
        /** @var \DateTime $timestamp */
        $timestamp = new \DateTime();
        $timestamp->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        $this->_data['@timestamp'] = $timestamp->format(\DateTime::ISO8601);
        return $this;
    }
}
