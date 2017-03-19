<?php

namespace Tests\TypeHierarchy;

use Tests\TestCase;

class GeneratorTest extends TestCase
{
    protected function getSection()
    {
        return 'typehierarchy';
    }
    public function testReflection()
    {
        require_once '/var/www/workspace/providr/web/wsdls/46/versions/54/packages/60/vendor/autoload.php';
        print_r((new \ReflectionClass('StructType\DetailReportLine'))->getProperties(\ReflectionProperty::IS_PUBLIC));
    }
}
