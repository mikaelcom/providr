<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for YetkiAl StructType.
 */
class YetkiAl extends AbstractStructBase
{
    /**
     * The eposta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $eposta;

    /**
     * Constructor method for YetkiAl.
     *
     * @uses YetkiAl::setEposta()
     *
     * @param string $eposta
     */
    public function __construct($eposta = null)
    {
        $this
            ->setEposta($eposta);
    }

    /**
     * Get eposta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta()
    {
        return isset($this->eposta) ? $this->eposta : null;
    }

    /**
     * Set eposta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta
     *
     * @return \StructType\YetkiAl
     */
    public function setEposta($eposta = null)
    {
        // validation for constraint: string
        if (!is_null($eposta) && !is_string($eposta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta)), __LINE__);
        }
        if (is_null($eposta) || (is_array($eposta) && empty($eposta))) {
            unset($this->eposta);
        } else {
            $this->eposta = $eposta;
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
     * @return \StructType\YetkiAl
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
