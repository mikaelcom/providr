<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for dateType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DateType extends AbstractStructBase
{
    /**
     * The created
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Created
     */
    public $created;
    /**
     * The modified
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Modified
     */
    public $modified;
    /**
     * The issued
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Issued
     */
    public $issued;
    /**
     * The alternative
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Alternative
     */
    public $alternative;

    /**
     * Constructor method for dateType.
     *
     * @uses DateType::setCreated()
     * @uses DateType::setModified()
     * @uses DateType::setIssued()
     * @uses DateType::setAlternative()
     *
     * @param \Capture\StructType\Created     $created
     * @param \Capture\StructType\Modified    $modified
     * @param \Capture\StructType\Issued      $issued
     * @param \Capture\StructType\Alternative $alternative
     */
    public function __construct(\Capture\StructType\Created $created = null, \Capture\StructType\Modified $modified = null, \Capture\StructType\Issued $issued = null, \Capture\StructType\Alternative $alternative = null)
    {
        $this
            ->setCreated($created)
            ->setModified($modified)
            ->setIssued($issued)
            ->setAlternative($alternative);
    }

    /**
     * Get created value.
     *
     * @return \Capture\StructType\Created|null
     */
    public function getCreated()
    {
        return $this->created;
    }

    /**
     * Set created value.
     *
     * @param \Capture\StructType\Created $created
     *
     * @return \Capture\StructType\DateType
     */
    public function setCreated(\Capture\StructType\Created $created = null)
    {
        $this->created = $created;

        return $this;
    }

    /**
     * Get modified value.
     *
     * @return \Capture\StructType\Modified|null
     */
    public function getModified()
    {
        return $this->modified;
    }

    /**
     * Set modified value.
     *
     * @param \Capture\StructType\Modified $modified
     *
     * @return \Capture\StructType\DateType
     */
    public function setModified(\Capture\StructType\Modified $modified = null)
    {
        $this->modified = $modified;

        return $this;
    }

    /**
     * Get issued value.
     *
     * @return \Capture\StructType\Issued|null
     */
    public function getIssued()
    {
        return $this->issued;
    }

    /**
     * Set issued value.
     *
     * @param \Capture\StructType\Issued $issued
     *
     * @return \Capture\StructType\DateType
     */
    public function setIssued(\Capture\StructType\Issued $issued = null)
    {
        $this->issued = $issued;

        return $this;
    }

    /**
     * Get alternative value.
     *
     * @return \Capture\StructType\Alternative|null
     */
    public function getAlternative()
    {
        return $this->alternative;
    }

    /**
     * Set alternative value.
     *
     * @param \Capture\StructType\Alternative $alternative
     *
     * @return \Capture\StructType\DateType
     */
    public function setAlternative(\Capture\StructType\Alternative $alternative = null)
    {
        $this->alternative = $alternative;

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
     * @return \Capture\StructType\DateType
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
