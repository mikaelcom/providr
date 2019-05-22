<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Web ServiceType.
 */
class Web extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named WebSitelesiIDyeGoreGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitelesiIDyeGoreGetir $parameters
     *
     * @return \StructType\WebSitelesiIDyeGoreGetirResponse|bool
     */
    public function WebSitelesiIDyeGoreGetir(\StructType\WebSitelesiIDyeGoreGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitelesiIDyeGoreGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSitesiSorgulaByUrl.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitesiSorgulaByUrl $parameters
     *
     * @return \StructType\WebSitesiSorgulaByUrlResponse|bool
     */
    public function WebSitesiSorgulaByUrl(\StructType\WebSitesiSorgulaByUrl $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitesiSorgulaByUrl($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSiteleriSorgula.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSiteleriSorgula $parameters
     *
     * @return \StructType\WebSiteleriSorgulaResponse|bool
     */
    public function WebSiteleriSorgula(\StructType\WebSiteleriSorgula $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSiteleriSorgula($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSiteleriSorgulaWithCache.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSiteleriSorgulaWithCache $parameters
     *
     * @return \StructType\WebSiteleriSorgulaWithCacheResponse|bool
     */
    public function WebSiteleriSorgulaWithCache(\StructType\WebSiteleriSorgulaWithCache $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSiteleriSorgulaWithCache($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSitesiUstUrlGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitesiUstUrlGetir $parameters
     *
     * @return \StructType\WebSitesiUstUrlGetirResponse|bool
     */
    public function WebSitesiUstUrlGetir(\StructType\WebSitesiUstUrlGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitesiUstUrlGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSitesiEkle.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitesiEkle $parameters
     *
     * @return \StructType\WebSitesiEkleResponse|bool
     */
    public function WebSitesiEkle(\StructType\WebSitesiEkle $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitesiEkle($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSitesiGuncelle.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitesiGuncelle $parameters
     *
     * @return \StructType\WebSitesiGuncelleResponse|bool
     */
    public function WebSitesiGuncelle(\StructType\WebSitesiGuncelle $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitesiGuncelle($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSitesiSil.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSitesiSil $parameters
     *
     * @return \StructType\WebSitesiSilResponse|bool
     */
    public function WebSitesiSil(\StructType\WebSitesiSil $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSitesiSil($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSiteYoneticisiEkle.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSiteYoneticisiEkle $parameters
     *
     * @return \StructType\WebSiteYoneticisiEkleResponse|bool
     */
    public function WebSiteYoneticisiEkle(\StructType\WebSiteYoneticisiEkle $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSiteYoneticisiEkle($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSiteYoneticisiSil.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSiteYoneticisiSil $parameters
     *
     * @return \StructType\WebSiteYoneticisiSilResponse|bool
     */
    public function WebSiteYoneticisiSil(\StructType\WebSiteYoneticisiSil $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSiteYoneticisiSil($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named WebSiteYetkiSorgula.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\WebSiteYetkiSorgula $parameters
     *
     * @return \StructType\WebSiteYetkiSorgulaResponse|bool
     */
    public function WebSiteYetkiSorgula(\StructType\WebSiteYetkiSorgula $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->WebSiteYetkiSorgula($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Returns the result.
     *
     * @see AbstractSoapClientBase::getResult()
     *
     * @return \StructType\WebSiteleriSorgulaResponse|\StructType\WebSiteleriSorgulaWithCacheResponse|\StructType\WebSitelesiIDyeGoreGetirResponse|\StructType\WebSitesiEkleResponse|\StructType\WebSitesiGuncelleResponse|\StructType\WebSitesiSilResponse|\StructType\WebSitesiSorgulaByUrlResponse|\StructType\WebSitesiUstUrlGetirResponse|\StructType\WebSiteYetkiSorgulaResponse|\StructType\WebSiteYoneticisiEkleResponse|\StructType\WebSiteYoneticisiSilResponse
     */
    public function getResult()
    {
        return parent::getResult();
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
