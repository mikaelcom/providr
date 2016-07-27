<?php
namespace AppBundle\Entity\Traits;

use Doctrine\Common\Collections\Collection;

trait ArrayUtility {
    protected function getFirst(Collection $array)
    {
        if ($array->count() > 0 && $array->offsetExists(0)) {
            return $array->offsetGet(0);
        }
        return null;
    }
    protected function getLast(Collection $array)
    {
        if ($array->count() > 0 && $array->offsetExists($array->count() - 1)) {
            return $array->offsetGet($array->count() - 1);
        }
        return null;
    }
}

