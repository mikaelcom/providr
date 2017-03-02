<?php

namespace AppBundle\Repository;

use AppBundle\Entity\User;
use AppBundle\Entity\Invoice;

class InvoiceRepository extends EntityRepository
{
    /**
     * @param User $user
     * @param string $token
     * @return Invoice|null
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
