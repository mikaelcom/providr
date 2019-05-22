<?php

namespace App\Elastic;

use DateTime;
use DateTimeZone;
use FOS\ElasticaBundle\Elastica\Client as EsClient;

class Client extends EsClient
{
    public function getIndex($name)
    {
        $currentDateTime = new DateTime();
        $currentDateTime->setTimezone(new DateTimeZone(date_default_timezone_get()));
        $name = str_replace('yyyy.mm.dd', $currentDateTime->format('Y.m.d'), $name);

        return parent::getIndex($name);
    }
}
