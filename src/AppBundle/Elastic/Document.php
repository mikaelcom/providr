<?php

namespace AppBundle\Elastic;

use Elastica\Document as EsDocument;

class Document extends EsDocument
{
    public function __construct($id = '', $data = [], $type = '', $index = '')
    {
        /** @var \DateTime $timestamp */
        $timestamp = \DateTime::createFromFormat('U', time());
        $timestamp->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        $data['@timestamp'] = $timestamp->format(\DateTime::ISO8601);
        parent::__construct($id,$data,$type,$index);
    }
}
