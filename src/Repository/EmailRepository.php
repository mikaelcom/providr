<?php

namespace App\Repository;

use App\Entity\Email;
use DateTime;
use Doctrine\DBAL\Driver\Statement;

class EmailRepository extends EntityRepository
{
    /**
     * @return Email[]
     */
    public function findUnsetEmails()
    {
        return $this->findBySent(null);
    }

    /**
     * @param Email $email
     *
     * @return mixed|Statement|null
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function markAsSent(Email $email)
    {
        $email->setSent(new DateTime());
        $this->getEntityManager()->persist($email);

        return $this->getEntityManager()->flush($email);
    }
}
