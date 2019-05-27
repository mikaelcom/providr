<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for User StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:User.
 */
class User extends AbstractStructBase
{
    /**
     * The Addresses
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Addresses;
    /**
     * The AgreedToTerms
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $AgreedToTerms;
    /**
     * The Aliases
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $Aliases;
    /**
     * The ChangePasswordAtNextLogin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $ChangePasswordAtNextLogin;
    /**
     * The CreationTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $CreationTime;
    /**
     * The CreationTimeRaw
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $CreationTimeRaw;
    /**
     * The CustomSchemas
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     */
    public $CustomSchemas;
    /**
     * The CustomerId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $CustomerId;
    /**
     * The DeletionTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $DeletionTime;
    /**
     * The DeletionTimeRaw
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $DeletionTimeRaw;
    /**
     * The ETag
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ETag;
    /**
     * The Emails
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Emails;
    /**
     * The ExternalIds
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $ExternalIds;
    /**
     * The HashFunction
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $HashFunction;
    /**
     * The Id
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Id;
    /**
     * The Ims
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Ims;
    /**
     * The IncludeInGlobalAddressList
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $IncludeInGlobalAddressList;
    /**
     * The IpWhitelisted
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $IpWhitelisted;
    /**
     * The IsAdmin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $IsAdmin;
    /**
     * The IsDelegatedAdmin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $IsDelegatedAdmin;
    /**
     * The IsMailboxSetup
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $IsMailboxSetup;
    /**
     * The Kind
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Kind;
    /**
     * The LastLoginTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LastLoginTime;
    /**
     * The LastLoginTimeRaw
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LastLoginTimeRaw;
    /**
     * The Name
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\UserName
     */
    public $Name;
    /**
     * The NonEditableAliases
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $NonEditableAliases;
    /**
     * The Notes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Notes;
    /**
     * The OrgUnitPath
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OrgUnitPath;
    /**
     * The Organizations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Organizations;
    /**
     * The Password
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Password;
    /**
     * The Phones
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Phones;
    /**
     * The PrimaryEmail
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $PrimaryEmail;
    /**
     * The Relations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Relations;
    /**
     * The Suspended
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $Suspended;
    /**
     * The SuspensionReason
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SuspensionReason;
    /**
     * The ThumbnailPhotoEtag
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ThumbnailPhotoEtag;
    /**
     * The ThumbnailPhotoUrl
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ThumbnailPhotoUrl;
    /**
     * The Websites
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var mixed
     */
    public $Websites;

    /**
     * Constructor method for User.
     *
     * @uses User::setAddresses()
     * @uses User::setAgreedToTerms()
     * @uses User::setAliases()
     * @uses User::setChangePasswordAtNextLogin()
     * @uses User::setCreationTime()
     * @uses User::setCreationTimeRaw()
     * @uses User::setCustomSchemas()
     * @uses User::setCustomerId()
     * @uses User::setDeletionTime()
     * @uses User::setDeletionTimeRaw()
     * @uses User::setETag()
     * @uses User::setEmails()
     * @uses User::setExternalIds()
     * @uses User::setHashFunction()
     * @uses User::setId()
     * @uses User::setIms()
     * @uses User::setIncludeInGlobalAddressList()
     * @uses User::setIpWhitelisted()
     * @uses User::setIsAdmin()
     * @uses User::setIsDelegatedAdmin()
     * @uses User::setIsMailboxSetup()
     * @uses User::setKind()
     * @uses User::setLastLoginTime()
     * @uses User::setLastLoginTimeRaw()
     * @uses User::setName()
     * @uses User::setNonEditableAliases()
     * @uses User::setNotes()
     * @uses User::setOrgUnitPath()
     * @uses User::setOrganizations()
     * @uses User::setPassword()
     * @uses User::setPhones()
     * @uses User::setPrimaryEmail()
     * @uses User::setRelations()
     * @uses User::setSuspended()
     * @uses User::setSuspensionReason()
     * @uses User::setThumbnailPhotoEtag()
     * @uses User::setThumbnailPhotoUrl()
     * @uses User::setWebsites()
     *
     * @param mixed                                                                    $addresses
     * @param bool                                                                     $agreedToTerms
     * @param \ArrayType\ArrayOfstring                                                 $aliases
     * @param bool                                                                     $changePasswordAtNextLogin
     * @param string                                                                   $creationTime
     * @param string                                                                   $creationTimeRaw
     * @param \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $customSchemas
     * @param string                                                                   $customerId
     * @param string                                                                   $deletionTime
     * @param string                                                                   $deletionTimeRaw
     * @param string                                                                   $eTag
     * @param mixed                                                                    $emails
     * @param mixed                                                                    $externalIds
     * @param string                                                                   $hashFunction
     * @param string                                                                   $id
     * @param mixed                                                                    $ims
     * @param bool                                                                     $includeInGlobalAddressList
     * @param bool                                                                     $ipWhitelisted
     * @param bool                                                                     $isAdmin
     * @param bool                                                                     $isDelegatedAdmin
     * @param bool                                                                     $isMailboxSetup
     * @param string                                                                   $kind
     * @param string                                                                   $lastLoginTime
     * @param string                                                                   $lastLoginTimeRaw
     * @param \StructType\UserName                                                     $name
     * @param \ArrayType\ArrayOfstring                                                 $nonEditableAliases
     * @param mixed                                                                    $notes
     * @param string                                                                   $orgUnitPath
     * @param mixed                                                                    $organizations
     * @param string                                                                   $password
     * @param mixed                                                                    $phones
     * @param string                                                                   $primaryEmail
     * @param mixed                                                                    $relations
     * @param bool                                                                     $suspended
     * @param string                                                                   $suspensionReason
     * @param string                                                                   $thumbnailPhotoEtag
     * @param string                                                                   $thumbnailPhotoUrl
     * @param mixed                                                                    $websites
     */
    public function __construct($addresses = null, $agreedToTerms = null, \ArrayType\ArrayOfstring $aliases = null, $changePasswordAtNextLogin = null, $creationTime = null, $creationTimeRaw = null, \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $customSchemas = null, $customerId = null, $deletionTime = null, $deletionTimeRaw = null, $eTag = null, $emails = null, $externalIds = null, $hashFunction = null, $id = null, $ims = null, $includeInGlobalAddressList = null, $ipWhitelisted = null, $isAdmin = null, $isDelegatedAdmin = null, $isMailboxSetup = null, $kind = null, $lastLoginTime = null, $lastLoginTimeRaw = null, \StructType\UserName $name = null, \ArrayType\ArrayOfstring $nonEditableAliases = null, $notes = null, $orgUnitPath = null, $organizations = null, $password = null, $phones = null, $primaryEmail = null, $relations = null, $suspended = null, $suspensionReason = null, $thumbnailPhotoEtag = null, $thumbnailPhotoUrl = null, $websites = null)
    {
        $this
            ->setAddresses($addresses)
            ->setAgreedToTerms($agreedToTerms)
            ->setAliases($aliases)
            ->setChangePasswordAtNextLogin($changePasswordAtNextLogin)
            ->setCreationTime($creationTime)
            ->setCreationTimeRaw($creationTimeRaw)
            ->setCustomSchemas($customSchemas)
            ->setCustomerId($customerId)
            ->setDeletionTime($deletionTime)
            ->setDeletionTimeRaw($deletionTimeRaw)
            ->setETag($eTag)
            ->setEmails($emails)
            ->setExternalIds($externalIds)
            ->setHashFunction($hashFunction)
            ->setId($id)
            ->setIms($ims)
            ->setIncludeInGlobalAddressList($includeInGlobalAddressList)
            ->setIpWhitelisted($ipWhitelisted)
            ->setIsAdmin($isAdmin)
            ->setIsDelegatedAdmin($isDelegatedAdmin)
            ->setIsMailboxSetup($isMailboxSetup)
            ->setKind($kind)
            ->setLastLoginTime($lastLoginTime)
            ->setLastLoginTimeRaw($lastLoginTimeRaw)
            ->setName($name)
            ->setNonEditableAliases($nonEditableAliases)
            ->setNotes($notes)
            ->setOrgUnitPath($orgUnitPath)
            ->setOrganizations($organizations)
            ->setPassword($password)
            ->setPhones($phones)
            ->setPrimaryEmail($primaryEmail)
            ->setRelations($relations)
            ->setSuspended($suspended)
            ->setSuspensionReason($suspensionReason)
            ->setThumbnailPhotoEtag($thumbnailPhotoEtag)
            ->setThumbnailPhotoUrl($thumbnailPhotoUrl)
            ->setWebsites($websites);
    }

    /**
     * Get Addresses value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getAddresses()
    {
        return isset($this->Addresses) ? $this->Addresses : null;
    }

    /**
     * Set Addresses value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $addresses
     *
     * @return \StructType\User
     */
    public function setAddresses($addresses = null)
    {
        if (is_null($addresses) || (is_array($addresses) && empty($addresses))) {
            unset($this->Addresses);
        } else {
            $this->Addresses = $addresses;
        }

        return $this;
    }

    /**
     * Get AgreedToTerms value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getAgreedToTerms()
    {
        return isset($this->AgreedToTerms) ? $this->AgreedToTerms : null;
    }

    /**
     * Set AgreedToTerms value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $agreedToTerms
     *
     * @return \StructType\User
     */
    public function setAgreedToTerms($agreedToTerms = null)
    {
        if (is_null($agreedToTerms) || (is_array($agreedToTerms) && empty($agreedToTerms))) {
            unset($this->AgreedToTerms);
        } else {
            $this->AgreedToTerms = $agreedToTerms;
        }

        return $this;
    }

    /**
     * Get Aliases value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getAliases()
    {
        return isset($this->Aliases) ? $this->Aliases : null;
    }

    /**
     * Set Aliases value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $aliases
     *
     * @return \StructType\User
     */
    public function setAliases(\ArrayType\ArrayOfstring $aliases = null)
    {
        if (is_null($aliases) || (is_array($aliases) && empty($aliases))) {
            unset($this->Aliases);
        } else {
            $this->Aliases = $aliases;
        }

        return $this;
    }

    /**
     * Get ChangePasswordAtNextLogin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getChangePasswordAtNextLogin()
    {
        return isset($this->ChangePasswordAtNextLogin) ? $this->ChangePasswordAtNextLogin : null;
    }

    /**
     * Set ChangePasswordAtNextLogin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $changePasswordAtNextLogin
     *
     * @return \StructType\User
     */
    public function setChangePasswordAtNextLogin($changePasswordAtNextLogin = null)
    {
        if (is_null($changePasswordAtNextLogin) || (is_array($changePasswordAtNextLogin) && empty($changePasswordAtNextLogin))) {
            unset($this->ChangePasswordAtNextLogin);
        } else {
            $this->ChangePasswordAtNextLogin = $changePasswordAtNextLogin;
        }

        return $this;
    }

    /**
     * Get CreationTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCreationTime()
    {
        return isset($this->CreationTime) ? $this->CreationTime : null;
    }

    /**
     * Set CreationTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $creationTime
     *
     * @return \StructType\User
     */
    public function setCreationTime($creationTime = null)
    {
        // validation for constraint: string
        if (!is_null($creationTime) && !is_string($creationTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($creationTime)), __LINE__);
        }
        if (is_null($creationTime) || (is_array($creationTime) && empty($creationTime))) {
            unset($this->CreationTime);
        } else {
            $this->CreationTime = $creationTime;
        }

        return $this;
    }

    /**
     * Get CreationTimeRaw value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCreationTimeRaw()
    {
        return isset($this->CreationTimeRaw) ? $this->CreationTimeRaw : null;
    }

    /**
     * Set CreationTimeRaw value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $creationTimeRaw
     *
     * @return \StructType\User
     */
    public function setCreationTimeRaw($creationTimeRaw = null)
    {
        // validation for constraint: string
        if (!is_null($creationTimeRaw) && !is_string($creationTimeRaw)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($creationTimeRaw)), __LINE__);
        }
        if (is_null($creationTimeRaw) || (is_array($creationTimeRaw) && empty($creationTimeRaw))) {
            unset($this->CreationTimeRaw);
        } else {
            $this->CreationTimeRaw = $creationTimeRaw;
        }

        return $this;
    }

    /**
     * Get CustomSchemas value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
     */
    public function getCustomSchemas()
    {
        return isset($this->CustomSchemas) ? $this->CustomSchemas : null;
    }

    /**
     * Set CustomSchemas value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $customSchemas
     *
     * @return \StructType\User
     */
    public function setCustomSchemas(\ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $customSchemas = null)
    {
        if (is_null($customSchemas) || (is_array($customSchemas) && empty($customSchemas))) {
            unset($this->CustomSchemas);
        } else {
            $this->CustomSchemas = $customSchemas;
        }

        return $this;
    }

    /**
     * Get CustomerId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCustomerId()
    {
        return isset($this->CustomerId) ? $this->CustomerId : null;
    }

    /**
     * Set CustomerId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $customerId
     *
     * @return \StructType\User
     */
    public function setCustomerId($customerId = null)
    {
        // validation for constraint: string
        if (!is_null($customerId) && !is_string($customerId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($customerId)), __LINE__);
        }
        if (is_null($customerId) || (is_array($customerId) && empty($customerId))) {
            unset($this->CustomerId);
        } else {
            $this->CustomerId = $customerId;
        }

        return $this;
    }

    /**
     * Get DeletionTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDeletionTime()
    {
        return isset($this->DeletionTime) ? $this->DeletionTime : null;
    }

    /**
     * Set DeletionTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $deletionTime
     *
     * @return \StructType\User
     */
    public function setDeletionTime($deletionTime = null)
    {
        // validation for constraint: string
        if (!is_null($deletionTime) && !is_string($deletionTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($deletionTime)), __LINE__);
        }
        if (is_null($deletionTime) || (is_array($deletionTime) && empty($deletionTime))) {
            unset($this->DeletionTime);
        } else {
            $this->DeletionTime = $deletionTime;
        }

        return $this;
    }

    /**
     * Get DeletionTimeRaw value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDeletionTimeRaw()
    {
        return isset($this->DeletionTimeRaw) ? $this->DeletionTimeRaw : null;
    }

    /**
     * Set DeletionTimeRaw value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $deletionTimeRaw
     *
     * @return \StructType\User
     */
    public function setDeletionTimeRaw($deletionTimeRaw = null)
    {
        // validation for constraint: string
        if (!is_null($deletionTimeRaw) && !is_string($deletionTimeRaw)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($deletionTimeRaw)), __LINE__);
        }
        if (is_null($deletionTimeRaw) || (is_array($deletionTimeRaw) && empty($deletionTimeRaw))) {
            unset($this->DeletionTimeRaw);
        } else {
            $this->DeletionTimeRaw = $deletionTimeRaw;
        }

        return $this;
    }

    /**
     * Get ETag value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getETag()
    {
        return isset($this->ETag) ? $this->ETag : null;
    }

    /**
     * Set ETag value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eTag
     *
     * @return \StructType\User
     */
    public function setETag($eTag = null)
    {
        // validation for constraint: string
        if (!is_null($eTag) && !is_string($eTag)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eTag)), __LINE__);
        }
        if (is_null($eTag) || (is_array($eTag) && empty($eTag))) {
            unset($this->ETag);
        } else {
            $this->ETag = $eTag;
        }

        return $this;
    }

    /**
     * Get Emails value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getEmails()
    {
        return isset($this->Emails) ? $this->Emails : null;
    }

    /**
     * Set Emails value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $emails
     *
     * @return \StructType\User
     */
    public function setEmails($emails = null)
    {
        if (is_null($emails) || (is_array($emails) && empty($emails))) {
            unset($this->Emails);
        } else {
            $this->Emails = $emails;
        }

        return $this;
    }

    /**
     * Get ExternalIds value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getExternalIds()
    {
        return isset($this->ExternalIds) ? $this->ExternalIds : null;
    }

    /**
     * Set ExternalIds value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $externalIds
     *
     * @return \StructType\User
     */
    public function setExternalIds($externalIds = null)
    {
        if (is_null($externalIds) || (is_array($externalIds) && empty($externalIds))) {
            unset($this->ExternalIds);
        } else {
            $this->ExternalIds = $externalIds;
        }

        return $this;
    }

    /**
     * Get HashFunction value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHashFunction()
    {
        return isset($this->HashFunction) ? $this->HashFunction : null;
    }

    /**
     * Set HashFunction value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $hashFunction
     *
     * @return \StructType\User
     */
    public function setHashFunction($hashFunction = null)
    {
        // validation for constraint: string
        if (!is_null($hashFunction) && !is_string($hashFunction)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($hashFunction)), __LINE__);
        }
        if (is_null($hashFunction) || (is_array($hashFunction) && empty($hashFunction))) {
            unset($this->HashFunction);
        } else {
            $this->HashFunction = $hashFunction;
        }

        return $this;
    }

    /**
     * Get Id value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getId()
    {
        return isset($this->Id) ? $this->Id : null;
    }

    /**
     * Set Id value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $id
     *
     * @return \StructType\User
     */
    public function setId($id = null)
    {
        // validation for constraint: string
        if (!is_null($id) && !is_string($id)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($id)), __LINE__);
        }
        if (is_null($id) || (is_array($id) && empty($id))) {
            unset($this->Id);
        } else {
            $this->Id = $id;
        }

        return $this;
    }

    /**
     * Get Ims value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getIms()
    {
        return isset($this->Ims) ? $this->Ims : null;
    }

    /**
     * Set Ims value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $ims
     *
     * @return \StructType\User
     */
    public function setIms($ims = null)
    {
        if (is_null($ims) || (is_array($ims) && empty($ims))) {
            unset($this->Ims);
        } else {
            $this->Ims = $ims;
        }

        return $this;
    }

    /**
     * Get IncludeInGlobalAddressList value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getIncludeInGlobalAddressList()
    {
        return isset($this->IncludeInGlobalAddressList) ? $this->IncludeInGlobalAddressList : null;
    }

    /**
     * Set IncludeInGlobalAddressList value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $includeInGlobalAddressList
     *
     * @return \StructType\User
     */
    public function setIncludeInGlobalAddressList($includeInGlobalAddressList = null)
    {
        if (is_null($includeInGlobalAddressList) || (is_array($includeInGlobalAddressList) && empty($includeInGlobalAddressList))) {
            unset($this->IncludeInGlobalAddressList);
        } else {
            $this->IncludeInGlobalAddressList = $includeInGlobalAddressList;
        }

        return $this;
    }

    /**
     * Get IpWhitelisted value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getIpWhitelisted()
    {
        return isset($this->IpWhitelisted) ? $this->IpWhitelisted : null;
    }

    /**
     * Set IpWhitelisted value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $ipWhitelisted
     *
     * @return \StructType\User
     */
    public function setIpWhitelisted($ipWhitelisted = null)
    {
        if (is_null($ipWhitelisted) || (is_array($ipWhitelisted) && empty($ipWhitelisted))) {
            unset($this->IpWhitelisted);
        } else {
            $this->IpWhitelisted = $ipWhitelisted;
        }

        return $this;
    }

    /**
     * Get IsAdmin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getIsAdmin()
    {
        return isset($this->IsAdmin) ? $this->IsAdmin : null;
    }

    /**
     * Set IsAdmin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $isAdmin
     *
     * @return \StructType\User
     */
    public function setIsAdmin($isAdmin = null)
    {
        if (is_null($isAdmin) || (is_array($isAdmin) && empty($isAdmin))) {
            unset($this->IsAdmin);
        } else {
            $this->IsAdmin = $isAdmin;
        }

        return $this;
    }

    /**
     * Get IsDelegatedAdmin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getIsDelegatedAdmin()
    {
        return isset($this->IsDelegatedAdmin) ? $this->IsDelegatedAdmin : null;
    }

    /**
     * Set IsDelegatedAdmin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $isDelegatedAdmin
     *
     * @return \StructType\User
     */
    public function setIsDelegatedAdmin($isDelegatedAdmin = null)
    {
        if (is_null($isDelegatedAdmin) || (is_array($isDelegatedAdmin) && empty($isDelegatedAdmin))) {
            unset($this->IsDelegatedAdmin);
        } else {
            $this->IsDelegatedAdmin = $isDelegatedAdmin;
        }

        return $this;
    }

    /**
     * Get IsMailboxSetup value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getIsMailboxSetup()
    {
        return isset($this->IsMailboxSetup) ? $this->IsMailboxSetup : null;
    }

    /**
     * Set IsMailboxSetup value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $isMailboxSetup
     *
     * @return \StructType\User
     */
    public function setIsMailboxSetup($isMailboxSetup = null)
    {
        if (is_null($isMailboxSetup) || (is_array($isMailboxSetup) && empty($isMailboxSetup))) {
            unset($this->IsMailboxSetup);
        } else {
            $this->IsMailboxSetup = $isMailboxSetup;
        }

        return $this;
    }

    /**
     * Get Kind value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKind()
    {
        return isset($this->Kind) ? $this->Kind : null;
    }

    /**
     * Set Kind value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kind
     *
     * @return \StructType\User
     */
    public function setKind($kind = null)
    {
        // validation for constraint: string
        if (!is_null($kind) && !is_string($kind)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kind)), __LINE__);
        }
        if (is_null($kind) || (is_array($kind) && empty($kind))) {
            unset($this->Kind);
        } else {
            $this->Kind = $kind;
        }

        return $this;
    }

    /**
     * Get LastLoginTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLastLoginTime()
    {
        return isset($this->LastLoginTime) ? $this->LastLoginTime : null;
    }

    /**
     * Set LastLoginTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lastLoginTime
     *
     * @return \StructType\User
     */
    public function setLastLoginTime($lastLoginTime = null)
    {
        // validation for constraint: string
        if (!is_null($lastLoginTime) && !is_string($lastLoginTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lastLoginTime)), __LINE__);
        }
        if (is_null($lastLoginTime) || (is_array($lastLoginTime) && empty($lastLoginTime))) {
            unset($this->LastLoginTime);
        } else {
            $this->LastLoginTime = $lastLoginTime;
        }

        return $this;
    }

    /**
     * Get LastLoginTimeRaw value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLastLoginTimeRaw()
    {
        return isset($this->LastLoginTimeRaw) ? $this->LastLoginTimeRaw : null;
    }

    /**
     * Set LastLoginTimeRaw value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lastLoginTimeRaw
     *
     * @return \StructType\User
     */
    public function setLastLoginTimeRaw($lastLoginTimeRaw = null)
    {
        // validation for constraint: string
        if (!is_null($lastLoginTimeRaw) && !is_string($lastLoginTimeRaw)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lastLoginTimeRaw)), __LINE__);
        }
        if (is_null($lastLoginTimeRaw) || (is_array($lastLoginTimeRaw) && empty($lastLoginTimeRaw))) {
            unset($this->LastLoginTimeRaw);
        } else {
            $this->LastLoginTimeRaw = $lastLoginTimeRaw;
        }

        return $this;
    }

    /**
     * Get Name value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\UserName|null
     */
    public function getName()
    {
        return isset($this->Name) ? $this->Name : null;
    }

    /**
     * Set Name value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\UserName $name
     *
     * @return \StructType\User
     */
    public function setName(\StructType\UserName $name = null)
    {
        if (is_null($name) || (is_array($name) && empty($name))) {
            unset($this->Name);
        } else {
            $this->Name = $name;
        }

        return $this;
    }

    /**
     * Get NonEditableAliases value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getNonEditableAliases()
    {
        return isset($this->NonEditableAliases) ? $this->NonEditableAliases : null;
    }

    /**
     * Set NonEditableAliases value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $nonEditableAliases
     *
     * @return \StructType\User
     */
    public function setNonEditableAliases(\ArrayType\ArrayOfstring $nonEditableAliases = null)
    {
        if (is_null($nonEditableAliases) || (is_array($nonEditableAliases) && empty($nonEditableAliases))) {
            unset($this->NonEditableAliases);
        } else {
            $this->NonEditableAliases = $nonEditableAliases;
        }

        return $this;
    }

    /**
     * Get Notes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getNotes()
    {
        return isset($this->Notes) ? $this->Notes : null;
    }

    /**
     * Set Notes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $notes
     *
     * @return \StructType\User
     */
    public function setNotes($notes = null)
    {
        if (is_null($notes) || (is_array($notes) && empty($notes))) {
            unset($this->Notes);
        } else {
            $this->Notes = $notes;
        }

        return $this;
    }

    /**
     * Get OrgUnitPath value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOrgUnitPath()
    {
        return isset($this->OrgUnitPath) ? $this->OrgUnitPath : null;
    }

    /**
     * Set OrgUnitPath value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $orgUnitPath
     *
     * @return \StructType\User
     */
    public function setOrgUnitPath($orgUnitPath = null)
    {
        // validation for constraint: string
        if (!is_null($orgUnitPath) && !is_string($orgUnitPath)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($orgUnitPath)), __LINE__);
        }
        if (is_null($orgUnitPath) || (is_array($orgUnitPath) && empty($orgUnitPath))) {
            unset($this->OrgUnitPath);
        } else {
            $this->OrgUnitPath = $orgUnitPath;
        }

        return $this;
    }

    /**
     * Get Organizations value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getOrganizations()
    {
        return isset($this->Organizations) ? $this->Organizations : null;
    }

    /**
     * Set Organizations value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $organizations
     *
     * @return \StructType\User
     */
    public function setOrganizations($organizations = null)
    {
        if (is_null($organizations) || (is_array($organizations) && empty($organizations))) {
            unset($this->Organizations);
        } else {
            $this->Organizations = $organizations;
        }

        return $this;
    }

    /**
     * Get Password value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPassword()
    {
        return isset($this->Password) ? $this->Password : null;
    }

    /**
     * Set Password value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $password
     *
     * @return \StructType\User
     */
    public function setPassword($password = null)
    {
        // validation for constraint: string
        if (!is_null($password) && !is_string($password)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($password)), __LINE__);
        }
        if (is_null($password) || (is_array($password) && empty($password))) {
            unset($this->Password);
        } else {
            $this->Password = $password;
        }

        return $this;
    }

    /**
     * Get Phones value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getPhones()
    {
        return isset($this->Phones) ? $this->Phones : null;
    }

    /**
     * Set Phones value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $phones
     *
     * @return \StructType\User
     */
    public function setPhones($phones = null)
    {
        if (is_null($phones) || (is_array($phones) && empty($phones))) {
            unset($this->Phones);
        } else {
            $this->Phones = $phones;
        }

        return $this;
    }

    /**
     * Get PrimaryEmail value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPrimaryEmail()
    {
        return isset($this->PrimaryEmail) ? $this->PrimaryEmail : null;
    }

    /**
     * Set PrimaryEmail value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $primaryEmail
     *
     * @return \StructType\User
     */
    public function setPrimaryEmail($primaryEmail = null)
    {
        // validation for constraint: string
        if (!is_null($primaryEmail) && !is_string($primaryEmail)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($primaryEmail)), __LINE__);
        }
        if (is_null($primaryEmail) || (is_array($primaryEmail) && empty($primaryEmail))) {
            unset($this->PrimaryEmail);
        } else {
            $this->PrimaryEmail = $primaryEmail;
        }

        return $this;
    }

    /**
     * Get Relations value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getRelations()
    {
        return isset($this->Relations) ? $this->Relations : null;
    }

    /**
     * Set Relations value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $relations
     *
     * @return \StructType\User
     */
    public function setRelations($relations = null)
    {
        if (is_null($relations) || (is_array($relations) && empty($relations))) {
            unset($this->Relations);
        } else {
            $this->Relations = $relations;
        }

        return $this;
    }

    /**
     * Get Suspended value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getSuspended()
    {
        return isset($this->Suspended) ? $this->Suspended : null;
    }

    /**
     * Set Suspended value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $suspended
     *
     * @return \StructType\User
     */
    public function setSuspended($suspended = null)
    {
        if (is_null($suspended) || (is_array($suspended) && empty($suspended))) {
            unset($this->Suspended);
        } else {
            $this->Suspended = $suspended;
        }

        return $this;
    }

    /**
     * Get SuspensionReason value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSuspensionReason()
    {
        return isset($this->SuspensionReason) ? $this->SuspensionReason : null;
    }

    /**
     * Set SuspensionReason value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $suspensionReason
     *
     * @return \StructType\User
     */
    public function setSuspensionReason($suspensionReason = null)
    {
        // validation for constraint: string
        if (!is_null($suspensionReason) && !is_string($suspensionReason)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($suspensionReason)), __LINE__);
        }
        if (is_null($suspensionReason) || (is_array($suspensionReason) && empty($suspensionReason))) {
            unset($this->SuspensionReason);
        } else {
            $this->SuspensionReason = $suspensionReason;
        }

        return $this;
    }

    /**
     * Get ThumbnailPhotoEtag value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getThumbnailPhotoEtag()
    {
        return isset($this->ThumbnailPhotoEtag) ? $this->ThumbnailPhotoEtag : null;
    }

    /**
     * Set ThumbnailPhotoEtag value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $thumbnailPhotoEtag
     *
     * @return \StructType\User
     */
    public function setThumbnailPhotoEtag($thumbnailPhotoEtag = null)
    {
        // validation for constraint: string
        if (!is_null($thumbnailPhotoEtag) && !is_string($thumbnailPhotoEtag)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($thumbnailPhotoEtag)), __LINE__);
        }
        if (is_null($thumbnailPhotoEtag) || (is_array($thumbnailPhotoEtag) && empty($thumbnailPhotoEtag))) {
            unset($this->ThumbnailPhotoEtag);
        } else {
            $this->ThumbnailPhotoEtag = $thumbnailPhotoEtag;
        }

        return $this;
    }

    /**
     * Get ThumbnailPhotoUrl value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getThumbnailPhotoUrl()
    {
        return isset($this->ThumbnailPhotoUrl) ? $this->ThumbnailPhotoUrl : null;
    }

    /**
     * Set ThumbnailPhotoUrl value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $thumbnailPhotoUrl
     *
     * @return \StructType\User
     */
    public function setThumbnailPhotoUrl($thumbnailPhotoUrl = null)
    {
        // validation for constraint: string
        if (!is_null($thumbnailPhotoUrl) && !is_string($thumbnailPhotoUrl)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($thumbnailPhotoUrl)), __LINE__);
        }
        if (is_null($thumbnailPhotoUrl) || (is_array($thumbnailPhotoUrl) && empty($thumbnailPhotoUrl))) {
            unset($this->ThumbnailPhotoUrl);
        } else {
            $this->ThumbnailPhotoUrl = $thumbnailPhotoUrl;
        }

        return $this;
    }

    /**
     * Get Websites value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return mixed|null
     */
    public function getWebsites()
    {
        return isset($this->Websites) ? $this->Websites : null;
    }

    /**
     * Set Websites value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param mixed $websites
     *
     * @return \StructType\User
     */
    public function setWebsites($websites = null)
    {
        if (is_null($websites) || (is_array($websites) && empty($websites))) {
            unset($this->Websites);
        } else {
            $this->Websites = $websites;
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
     * @return \StructType\User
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
