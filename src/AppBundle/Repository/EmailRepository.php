<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository;
use AppBundle\Entity\Email;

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
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function markAsSent(Email $email)
    {
        $email->setSent(new \DateTime());
        $this->getEntityManager()->persist($email);
        return $this->getEntityManager()->flush($email);
    }
}
