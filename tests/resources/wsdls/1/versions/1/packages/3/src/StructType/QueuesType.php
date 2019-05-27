<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueuesType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueuesType extends AbstractStructBase
{
    /**
     * The queue
     * Meta informations extracted from the WSDL
     * - ref: bms:queue.
     *
     * @var \Capture\StructType\QueueType
     */
    public $queue;

    /**
     * Constructor method for QueuesType.
     *
     * @uses QueuesType::setQueue()
     *
     * @param \Capture\StructType\QueueType $queue
     */
    public function __construct(\Capture\StructType\QueueType $queue = null)
    {
        $this
            ->setQueue($queue);
    }

    /**
     * Get queue value.
     *
     * @return \Capture\StructType\QueueType|null
     */
    public function getQueue()
    {
        return $this->queue;
    }

    /**
     * Set queue value.
     *
     * @param \Capture\StructType\QueueType $queue
     *
     * @return \Capture\StructType\QueuesType
     */
    public function setQueue(\Capture\StructType\QueueType $queue = null)
    {
        $this->queue = $queue;

        return $this;
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\QueuesType
     */
    public static function __set_state(array $array)
    {
        return parent::__set_state($array);
    }

    /**
     * Method returning the class name.
     *
     * @return string __CLASS__
     */
    public function __toString()
    {
        return __CLASS__;
    }
}
