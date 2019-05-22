<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetRoadSpeedsResponse StructType.
 */
class SetRoadSpeedsResponse extends AbstractStructBase
{
    /**
     * The SetRoadSpeedsResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Response
     */
    public $SetRoadSpeedsResult;

    /**
     * Constructor method for SetRoadSpeedsResponse.
     *
     * @uses SetRoadSpeedsResponse::setSetRoadSpeedsResult()
     *
     * @param \StructType\Response $setRoadSpeedsResult
     */
    public function __construct(\StructType\Response $setRoadSpeedsResult = null)
    {
        $this
            ->setSetRoadSpeedsResult($setRoadSpeedsResult);
    }

    /**
     * Get SetRoadSpeedsResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Response|null
     */
    public function getSetRoadSpeedsResult()
    {
        return isset($this->SetRoadSpeedsResult) ? $this->SetRoadSpeedsResult : null;
    }

    /**
     * Set SetRoadSpeedsResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Response $setRoadSpeedsResult
     *
     * @return \StructType\SetRoadSpeedsResponse
     */
    public function setSetRoadSpeedsResult(\StructType\Response $setRoadSpeedsResult = null)
    {
        if (is_null($setRoadSpeedsResult) || (is_array($setRoadSpeedsResult) && empty($setRoadSpeedsResult))) {
            unset($this->SetRoadSpeedsResult);
        } else {
            $this->SetRoadSpeedsResult = $setRoadSpeedsResult;
        }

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
     * @return \StructType\SetRoadSpeedsResponse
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
