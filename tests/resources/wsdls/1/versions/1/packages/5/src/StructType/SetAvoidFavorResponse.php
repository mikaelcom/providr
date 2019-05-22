<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetAvoidFavorResponse StructType.
 */
class SetAvoidFavorResponse extends AbstractStructBase
{
    /**
     * The SetAvoidFavorResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Response
     */
    public $SetAvoidFavorResult;

    /**
     * Constructor method for SetAvoidFavorResponse.
     *
     * @uses SetAvoidFavorResponse::setSetAvoidFavorResult()
     *
     * @param \StructType\Response $setAvoidFavorResult
     */
    public function __construct(\StructType\Response $setAvoidFavorResult = null)
    {
        $this
            ->setSetAvoidFavorResult($setAvoidFavorResult);
    }

    /**
     * Get SetAvoidFavorResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Response|null
     */
    public function getSetAvoidFavorResult()
    {
        return isset($this->SetAvoidFavorResult) ? $this->SetAvoidFavorResult : null;
    }

    /**
     * Set SetAvoidFavorResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Response $setAvoidFavorResult
     *
     * @return \StructType\SetAvoidFavorResponse
     */
    public function setSetAvoidFavorResult(\StructType\Response $setAvoidFavorResult = null)
    {
        if (is_null($setAvoidFavorResult) || (is_array($setAvoidFavorResult) && empty($setAvoidFavorResult))) {
            unset($this->SetAvoidFavorResult);
        } else {
            $this->SetAvoidFavorResult = $setAvoidFavorResult;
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
     * @return \StructType\SetAvoidFavorResponse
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
