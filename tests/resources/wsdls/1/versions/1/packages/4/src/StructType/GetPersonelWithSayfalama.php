<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelWithSayfalama StructType.
 */
class GetPersonelWithSayfalama extends AbstractStructBase
{
    /**
     * The request
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetPersonelWithSayfalamaRequest
     */
    public $request;

    /**
     * Constructor method for GetPersonelWithSayfalama.
     *
     * @uses GetPersonelWithSayfalama::setRequest()
     *
     * @param \StructType\GetPersonelWithSayfalamaRequest $request
     */
    public function __construct(\StructType\GetPersonelWithSayfalamaRequest $request = null)
    {
        $this
            ->setRequest($request);
    }

    /**
     * Get request value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetPersonelWithSayfalamaRequest|null
     */
    public function getRequest()
    {
        return isset($this->request) ? $this->request : null;
    }

    /**
     * Set request value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GetPersonelWithSayfalamaRequest $request
     *
     * @return \StructType\GetPersonelWithSayfalama
     */
    public function setRequest(\StructType\GetPersonelWithSayfalamaRequest $request = null)
    {
        if (is_null($request) || (is_array($request) && empty($request))) {
            unset($this->request);
        } else {
            $this->request = $request;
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
     * @return \StructType\GetPersonelWithSayfalama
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
