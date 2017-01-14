<?php

namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository as ORMEntityRepository;
use AppBundle\Entity\Entity;

class EntityRepository extends ORMEntityRepository
{
    /**
     * @param int $id
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function deleteById($id)
    {
        return $this->createQueryBuilder('e')
            ->delete()
            ->where('e.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->execute();
    }
    /**
     * @param array $result
     * @param string $field
     * @return int
     */
    protected function getCountResult($result, $field)
    {
        return (int) (is_array($result) && array_key_exists($field, $result) ? $result[$field] : 0);
    }
    /**
     * @param int $id
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function markAsToBeDeleted($id)
    {
        return $this->createQueryBuilder('e')
            ->update()
            ->where('e.id = :id')
            ->setParameter('id', $id)
            ->set(sprintf('e.%s', Entity::$deleteFieldName), Entity::$toBeDeleted)
            ->getQuery()
            ->execute();
    }
    /**
     * @return array
     */
    protected function findEntitiesToDelete()
    {
        return $this->createQueryBuilder('e')
            ->where(sprintf('e.%s = :delete', Entity::$deleteFieldName))
            ->setParameter('delete', Entity::$toBeDeleted)
            ->getQuery()
            ->getResult();
    }
}
