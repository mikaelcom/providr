<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Admin\AbstractAdmin as SonataAbstractAdmin;

abstract class AbstractAdmin extends SonataAbstractAdmin
{
    const MAX_PER_PAGE = 15;
    protected $datagridValues = array(
        '_page' => 1,
        '_per_page' => self::MAX_PER_PAGE,
        '_sort_order' => 'DESC',
        '_sort_by' => 'id',
    );
    protected $maxPerPage = self::MAX_PER_PAGE;
}
