<?php

namespace App\Entity\Traits;

use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;

trait ArrayUtility
{
    private $specialCollections = [];

    /**
     * @param Collection $array
     *
     * @return mixed|null
     */
    protected function getFirst(Collection $array)
    {
        if ($array->count() > 0 && $array->offsetExists(0)) {
            return $array->offsetGet(0);
        }

        return null;
    }

    /**
     * @param Collection $array
     *
     * @return mixed|null
     */
    protected function getLast(Collection $array)
    {
        if ($array->count() > 0 && $array->offsetExists($array->count() - 1)) {
            return $array->offsetGet($array->count() - 1);
        }

        return null;
    }

    /**
     * Avoid several same queries.
     *
     * @param string     $index
     * @param Collection $collection
     * @param Criteria   $criteria
     *
     * @return mixed
     */
    protected function filterSpecialCollection($index, Collection $collection, Criteria $criteria)
    {
        if (!is_scalar($index)) {
            return $collection->matching($criteria);
        }
        $key = sprintf('%s_%s', get_called_class(), $index);
        if (!array_key_exists($key, $this->specialCollections)) {
            $this->specialCollections[$key] = $collection->matching($criteria);
        }

        return $this->specialCollections[$key];
    }
}
