<?php

namespace App\Repository;

use Doctrine\DBAL\Driver\Statement;
use Doctrine\ORM\EntityRepository as ORMEntityRepository;
use App\Entity\Entity;

class EntityRepository extends ORMEntityRepository
{
    /**
     * @param int $id
     *
     * @return mixed|Statement|null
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
     * @param array  $result
     * @param string $field
     *
     * @return int
     */
    protected function getCountResult($result, $field)
    {
        return (int) (is_array($result) && array_key_exists($field, $result) ? $result[$field] : 0);
    }

    /**
     * @param int $id
     *
     * @return mixed|Statement|null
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

    protected function findEntitiesToDelete(string $deleteFieldName = null, string $deleteFieldValue = null)
    {
        return $this->createQueryBuilder('e')
            ->where(sprintf('e.%s = :delete', $deleteFieldName ?? Entity::$deleteFieldName))
            ->setParameter('delete', is_null($deleteFieldValue) ? Entity::$toBeDeleted : $deleteFieldValue)
            ->getQuery()
            ->getResult();
    }
}
