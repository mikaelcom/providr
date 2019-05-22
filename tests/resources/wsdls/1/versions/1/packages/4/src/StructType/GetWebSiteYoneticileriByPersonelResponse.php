<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetWebSiteYoneticileriByPersonelResponse StructType.
 */
class GetWebSiteYoneticileriByPersonelResponse extends AbstractStructBase
{
    /**
     * The GetWebSiteYoneticileriByPersonelResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGetWebSiteYoneticileriResponse
     */
    public $GetWebSiteYoneticileriByPersonelResult;

    /**
     * Constructor method for GetWebSiteYoneticileriByPersonelResponse.
     *
     * @uses GetWebSiteYoneticileriByPersonelResponse::setGetWebSiteYoneticileriByPersonelResult()
     *
     * @param \ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriByPersonelResult
     */
    public function __construct(\ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriByPersonelResult = null)
    {
        $this
            ->setGetWebSiteYoneticileriByPersonelResult($getWebSiteYoneticileriByPersonelResult);
    }

    /**
     * Get GetWebSiteYoneticileriByPersonelResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGetWebSiteYoneticileriResponse|null
     */
    public function getGetWebSiteYoneticileriByPersonelResult()
    {
        return isset($this->GetWebSiteYoneticileriByPersonelResult) ? $this->GetWebSiteYoneticileriByPersonelResult : null;
    }

    /**
     * Set GetWebSiteYoneticileriByPersonelResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriByPersonelResult
     *
     * @return \StructType\GetWebSiteYoneticileriByPersonelResponse
     */
    public function setGetWebSiteYoneticileriByPersonelResult(\ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriByPersonelResult = null)
    {
        if (is_null($getWebSiteYoneticileriByPersonelResult) || (is_array($getWebSiteYoneticileriByPersonelResult) && empty($getWebSiteYoneticileriByPersonelResult))) {
            unset($this->GetWebSiteYoneticileriByPersonelResult);
        } else {
            $this->GetWebSiteYoneticileriByPersonelResult = $getWebSiteYoneticileriByPersonelResult;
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
     * @return \StructType\GetWebSiteYoneticileriByPersonelResponse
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
