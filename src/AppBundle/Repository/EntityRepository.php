<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository as ORMEntityRepository;

class EntityRepository extends ORMEntityRepository
{
    /**
     * @param array $result
     * @param string $field
     * @return int
     */
    protected function getCountResult($result, $field)
    {
        return (int) (is_array($result) && array_key_exists($field, $result) ? $result[$field] : 0);
    }
}
