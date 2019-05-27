<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryJobRequestByIDType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type is part of the FIMS service common status interface and provides a mechanism query jobs and retrieve information associated to them. A client can request the status of multiple identified jobs.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueryJobRequestByIDType extends QueryJobRequestType
{
    /**
     * The jobID
     * Meta informations extracted from the WSDL
     * - documentation: This element carries the IDs of one or more jobs for which status is to be retrieved. | Mandatory | Not applicable | Unique identifiers that are based on SMPTE 2029, providing a generic representation for UUIDs, ULs and UMIDs. |
     * Although empty IDs are permitted, these should only be used for initial requests where the server is expected to create an identifier.
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - union: UUID | UMID | UL | EmptyID.
     *
     * @var string[]
     */
    public $jobID;

    /**
     * Constructor method for QueryJobRequestByIDType.
     *
     * @uses QueryJobRequestByIDType::setJobID()
     *
     * @param string[] $jobID
     */
    public function __construct(array $jobID = [])
    {
        $this
            ->setJobID($jobID);
    }

    /**
     * Get jobID value.
     *
     * @return string[]
     */
    public function getJobID()
    {
        return $this->jobID;
    }

    /**
     * Set jobID value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $jobID
     *
     * @return \Capture\StructType\QueryJobRequestByIDType
     */
    public function setJobID(array $jobID = [])
    {
        foreach ($jobID as $queryJobRequestByIDTypeJobIDItem) {
            // validation for constraint: itemType
            if (!is_string($queryJobRequestByIDTypeJobIDItem)) {
                throw new \InvalidArgumentException(sprintf('The jobID property can only contain items of string, "%s" given', is_object($queryJobRequestByIDTypeJobIDItem) ? get_class($queryJobRequestByIDTypeJobIDItem) : gettype($queryJobRequestByIDTypeJobIDItem)), __LINE__);
            }
        }
        $this->jobID = $jobID;

        return $this;
    }

    /**
     * Add item to jobID value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \Capture\StructType\QueryJobRequestByIDType
     */
    public function addToJobID($item)
    {
        // validation for constraint: itemType
        if (!is_string($item)) {
            throw new \InvalidArgumentException(sprintf('The jobID property can only contain items of string, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->jobID[] = $item;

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
     * @return \Capture\StructType\QueryJobRequestByIDType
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
