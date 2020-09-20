<?php

namespace App\Repository;

use App\Entity\Invoice;
use App\Entity\User;

class InvoiceRepository extends EntityRepository
{
    /**
     * @param string $token
     *
     * @return Invoice|null
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findOneInvoiceForUser(User $user, $token)
    {
        return $this->createQueryBuilder('i')
            ->where('i.user = :user')
            ->andWhere('i.token = :token')
            ->setParameter('user', $user)
            ->setParameter('token', $token)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
