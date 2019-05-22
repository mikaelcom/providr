<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Get ServiceType.
 */
class Get extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named GetOBSYillar.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetOBSYillar $parameters
     *
     * @return \StructType\GetOBSYillarResponse|bool
     */
    public function GetOBSYillar(\StructType\GetOBSYillar $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetOBSYillar($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetOgrenciListesi.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetOgrenciListesi $parameters
     *
     * @return \StructType\GetOgrenciListesiResponse|bool
     */
    public function GetOgrenciListesi(\StructType\GetOgrenciListesi $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetOgrenciListesi($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetUnitsById.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetUnitsById $parameters
     *
     * @return \StructType\GetUnitsByIdResponse|bool
     */
    public function GetUnitsById(\StructType\GetUnitsById $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetUnitsById($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named Get.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\Get $parameters
     *
     * @return \StructType\GetResponse|bool
     */
    public function Get(\StructType\Get $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->Get($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBirimler.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBirimler $parameters
     *
     * @return \StructType\GetBirimlerResponse|bool
     */
    public function GetBirimler(\StructType\GetBirimler $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBirimler($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBirimlerWithCache.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBirimlerWithCache $parameters
     *
     * @return \StructType\GetBirimlerWithCacheResponse|bool
     */
    public function GetBirimlerWithCache(\StructType\GetBirimlerWithCache $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBirimlerWithCache($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPersoneller.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetPersoneller $parameters
     *
     * @return \StructType\GetPersonellerResponse|bool
     */
    public function GetPersoneller(\StructType\GetPersoneller $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPersoneller($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBirimTipleri.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBirimTipleri $parameters
     *
     * @return \StructType\GetBirimTipleriResponse|bool
     */
    public function GetBirimTipleri(\StructType\GetBirimTipleri $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBirimTipleri($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetGorevlendirmeMaddeleri.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetGorevlendirmeMaddeleri $parameters
     *
     * @return \StructType\GetGorevlendirmeMaddeleriResponse|bool
     */
    public function GetGorevlendirmeMaddeleri(\StructType\GetGorevlendirmeMaddeleri $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetGorevlendirmeMaddeleri($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetIdariGorevTurleri.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetIdariGorevTurleri $parameters
     *
     * @return \StructType\GetIdariGorevTurleriResponse|bool
     */
    public function GetIdariGorevTurleri(\StructType\GetIdariGorevTurleri $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetIdariGorevTurleri($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named
     * GetKurulKomisyonTipleriTanimlariGorevleri.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetKurulKomisyonTipleriTanimlariGorevleri $parameters
     *
     * @return \StructType\GetKurulKomisyonTipleriTanimlariGorevleriResponse|bool
     */
    public function GetKurulKomisyonTipleriTanimlariGorevleri(\StructType\GetKurulKomisyonTipleriTanimlariGorevleri $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetKurulKomisyonTipleriTanimlariGorevleri($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetKurulKomisyonPersonel.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetKurulKomisyonPersonel $parameters
     *
     * @return \StructType\GetKurulKomisyonPersonelResponse|bool
     */
    public function GetKurulKomisyonPersonel(\StructType\GetKurulKomisyonPersonel $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetKurulKomisyonPersonel($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetGorevlendirmePersonel.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetGorevlendirmePersonel $parameters
     *
     * @return \StructType\GetGorevlendirmePersonelResponse|bool
     */
    public function GetGorevlendirmePersonel(\StructType\GetGorevlendirmePersonel $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetGorevlendirmePersonel($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetGorevlendirmePersonelSirali.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetGorevlendirmePersonelSirali $parameters
     *
     * @return \StructType\GetGorevlendirmePersonelSiraliResponse|bool
     */
    public function GetGorevlendirmePersonelSirali(\StructType\GetGorevlendirmePersonelSirali $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetGorevlendirmePersonelSirali($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPersonelItem.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetPersonelItem $parameters
     *
     * @return \StructType\GetPersonelItemResponse|bool
     */
    public function GetPersonelItem(\StructType\GetPersonelItem $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPersonelItem($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPersonelListesi.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetPersonelListesi $parameters
     *
     * @return \StructType\GetPersonelListesiResponse|bool
     */
    public function GetPersonelListesi(\StructType\GetPersonelListesi $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPersonelListesi($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPersonelWithSayfalama.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetPersonelWithSayfalama $parameters
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse|bool
     */
    public function GetPersonelWithSayfalama(\StructType\GetPersonelWithSayfalama $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPersonelWithSayfalama($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBirimSearch.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBirimSearch $parameters
     *
     * @return \StructType\GetBirimSearchResponse|bool
     */
    public function GetBirimSearch(\StructType\GetBirimSearch $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBirimSearch($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBirimByID.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBirimByID $parameters
     *
     * @return \StructType\GetBirimByIDResponse|bool
     */
    public function GetBirimByID(\StructType\GetBirimByID $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBirimByID($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetUstFakulteUstBirim.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetUstFakulteUstBirim $parameters
     *
     * @return \StructType\GetUstFakulteUstBirimResponse|bool
     */
    public function GetUstFakulteUstBirim(\StructType\GetUstFakulteUstBirim $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetUstFakulteUstBirim($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetWebSiteYoneticileriByPersonel.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetWebSiteYoneticileriByPersonel $parameters
     *
     * @return \StructType\GetWebSiteYoneticileriByPersonelResponse|bool
     */
    public function GetWebSiteYoneticileriByPersonel(\StructType\GetWebSiteYoneticileriByPersonel $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetWebSiteYoneticileriByPersonel($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetWebSiteYoneticileri.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetWebSiteYoneticileri $parameters
     *
     * @return \StructType\GetWebSiteYoneticileriResponse|bool
     */
    public function GetWebSiteYoneticileri(\StructType\GetWebSiteYoneticileri $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetWebSiteYoneticileri($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetBakiye.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetBakiye $parameters
     *
     * @return \StructType\GetBakiyeResponse|bool
     */
    public function GetBakiye(\StructType\GetBakiye $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetBakiye($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetYemekListesi.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetYemekListesi $parameters
     *
     * @return \StructType\GetYemekListesiResponse|bool
     */
    public function GetYemekListesi(\StructType\GetYemekListesi $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetYemekListesi($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetKartlar.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetKartlar $parameters
     *
     * @return \StructType\GetKartlarResponse|bool
     */
    public function GetKartlar(\StructType\GetKartlar $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetKartlar($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetKurumKartlari.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetKurumKartlari $parameters
     *
     * @return \StructType\GetKurumKartlariResponse|bool
     */
    public function GetKurumKartlari(\StructType\GetKurumKartlari $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetKurumKartlari($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named Get_IAS_PERSONEL_GOREVLER.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\Get_IAS_PERSONEL_GOREVLER $parameters
     *
     * @return \StructType\Get_IAS_PERSONEL_GOREVLERResponse|bool
     */
    public function Get_IAS_PERSONEL_GOREVLER(\StructType\Get_IAS_PERSONEL_GOREVLER $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->Get_IAS_PERSONEL_GOREVLER($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPersonelTakipCihazlari.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GetPersonelTakipCihazlari $parameters
     *
     * @return \StructType\GetPersonelTakipCihazlariResponse|bool
     */
    public function GetPersonelTakipCihazlari(\StructType\GetPersonelTakipCihazlari $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPersonelTakipCihazlari($parameters));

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
     * @return \StructType\GetBakiyeResponse|\StructType\GetBirimByIDResponse|\StructType\GetBirimlerResponse|\StructType\GetBirimlerWithCacheResponse|\StructType\GetBirimSearchResponse|\StructType\GetBirimTipleriResponse|\StructType\GetGorevlendirmeMaddeleriResponse|\StructType\GetGorevlendirmePersonelResponse|\StructType\GetGorevlendirmePersonelSiraliResponse|\StructType\GetIdariGorevTurleriResponse|\StructType\GetKartlarResponse|\StructType\GetKurulKomisyonPersonelResponse|\StructType\GetKurulKomisyonTipleriTanimlariGorevleriResponse|\StructType\GetKurumKartlariResponse|\StructType\GetOBSYillarResponse|\StructType\GetOgrenciListesiResponse|\StructType\GetPersonelItemResponse|\StructType\GetPersonellerResponse|\StructType\GetPersonelListesiResponse|\StructType\GetPersonelTakipCihazlariResponse|\StructType\GetPersonelWithSayfalamaResponse|\StructType\GetResponse|\StructType\GetUnitsByIdResponse|\StructType\GetUstFakulteUstBirimResponse|\StructType\GetWebSiteYoneticileriByPersonelResponse|\StructType\GetWebSiteYoneticileriResponse|\StructType\GetYemekListesiResponse|\StructType\Get_IAS_PERSONEL_GOREVLERResponse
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
