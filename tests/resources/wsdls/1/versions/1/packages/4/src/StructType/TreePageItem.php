<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TreePageItem StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TreePageItem.
 */
class TreePageItem extends AbstractStructBase
{
    /**
     * The TreeViewPageNodes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfTreeViewPageNode
     */
    public $TreeViewPageNodes;

    /**
     * Constructor method for TreePageItem.
     *
     * @uses TreePageItem::setTreeViewPageNodes()
     *
     * @param \ArrayType\ArrayOfTreeViewPageNode $treeViewPageNodes
     */
    public function __construct(\ArrayType\ArrayOfTreeViewPageNode $treeViewPageNodes = null)
    {
        $this
            ->setTreeViewPageNodes($treeViewPageNodes);
    }

    /**
     * Get TreeViewPageNodes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfTreeViewPageNode|null
     */
    public function getTreeViewPageNodes()
    {
        return isset($this->TreeViewPageNodes) ? $this->TreeViewPageNodes : null;
    }

    /**
     * Set TreeViewPageNodes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfTreeViewPageNode $treeViewPageNodes
     *
     * @return \StructType\TreePageItem
     */
    public function setTreeViewPageNodes(\ArrayType\ArrayOfTreeViewPageNode $treeViewPageNodes = null)
    {
        if (is_null($treeViewPageNodes) || (is_array($treeViewPageNodes) && empty($treeViewPageNodes))) {
            unset($this->TreeViewPageNodes);
        } else {
            $this->TreeViewPageNodes = $treeViewPageNodes;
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
     * @return \StructType\TreePageItem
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
