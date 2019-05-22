<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TCKimlikNumarayaGorePersonelOgrenciGetirResponse
 * StructType.
 */
class TCKimlikNumarayaGorePersonelOgrenciGetirResponse extends AbstractStructBase
{
    /**
     * The TCKimlikNumarayaGorePersonelOgrenciGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PersonelOgrenciTCKimlikResponse
     */
    public $TCKimlikNumarayaGorePersonelOgrenciGetirResult;

    /**
     * Constructor method for TCKimlikNumarayaGorePersonelOgrenciGetirResponse.
     *
     * @uses TCKimlikNumarayaGorePersonelOgrenciGetirResponse::setTCKimlikNumarayaGorePersonelOgrenciGetirResult()
     *
     * @param \StructType\PersonelOgrenciTCKimlikResponse $tCKimlikNumarayaGorePersonelOgrenciGetirResult
     */
    public function __construct(\StructType\PersonelOgrenciTCKimlikResponse $tCKimlikNumarayaGorePersonelOgrenciGetirResult = null)
    {
        $this
            ->setTCKimlikNumarayaGorePersonelOgrenciGetirResult($tCKimlikNumarayaGorePersonelOgrenciGetirResult);
    }

    /**
     * Get TCKimlikNumarayaGorePersonelOgrenciGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PersonelOgrenciTCKimlikResponse|null
     */
    public function getTCKimlikNumarayaGorePersonelOgrenciGetirResult()
    {
        return isset($this->TCKimlikNumarayaGorePersonelOgrenciGetirResult) ? $this->TCKimlikNumarayaGorePersonelOgrenciGetirResult : null;
    }

    /**
     * Set TCKimlikNumarayaGorePersonelOgrenciGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PersonelOgrenciTCKimlikResponse $tCKimlikNumarayaGorePersonelOgrenciGetirResult
     *
     * @return \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirResponse
     */
    public function setTCKimlikNumarayaGorePersonelOgrenciGetirResult(\StructType\PersonelOgrenciTCKimlikResponse $tCKimlikNumarayaGorePersonelOgrenciGetirResult = null)
    {
        if (is_null($tCKimlikNumarayaGorePersonelOgrenciGetirResult) || (is_array($tCKimlikNumarayaGorePersonelOgrenciGetirResult) && empty($tCKimlikNumarayaGorePersonelOgrenciGetirResult))) {
            unset($this->TCKimlikNumarayaGorePersonelOgrenciGetirResult);
        } else {
            $this->TCKimlikNumarayaGorePersonelOgrenciGetirResult = $tCKimlikNumarayaGorePersonelOgrenciGetirResult;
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
     * @return \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirResponse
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
