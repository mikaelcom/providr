<?php

namespace AppBundle\Repository;

class VoteRepository extends EntityRepository
{
    /**
     * @param string $type
     * @return string[]
     */
    public function countVotePerType($type)
    {
        return $this->createQueryBuilder('v')
            ->select('COUNT(v.id) as voteCount,v.value')
            ->where('v.type = :type')
            ->setParameter('type', $type)
            ->groupBy('v.value')
            ->getQuery()
            ->getArrayResult();
    }
    /**
     * @return string[]
     */
    public function getVotesPerFeature()
    {
        $votes = $this->countVotePerType('feature');
        $features = array();
        foreach ($votes as $vote) {
            $features[$vote['value']] = $vote['voteCount'];
        }
        return $features;
    }
}
