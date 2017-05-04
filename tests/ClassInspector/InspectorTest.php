<?php

namespace Tests\ClassInspector;

use Tests\TestCase;
use TokenReflection\Broker;
use TokenReflection\Broker\Backend\Memory;
use TokenReflection\ReflectionMethod;
use TokenReflection\ReflectionClass;
use AppBundle\ClassInspector\Inspector;
use AppBundle\Generator\Options;
use AppBundle\ClassInspector\Operation;
use AppBundle\ClassInspector\SoapHeader;
use AppBundle\ClassInspector\Parameter;

class InspectorTest extends TestCase
{
    protected function getSection()
    {
        return 'wsdls';
    }
    /**
     * WsdlPackageFile
     */
    protected function getCapturePackageFile()
    {
        return $this->getPackageFile($this->getPackage()->setId(3));
    }
    /**
     * WsdlPackageFile
     */
    protected function getHbsdestekPackageFile()
    {
        return $this->getPackageFile($this->getPackage()->setId(4));
    }
    /**
     * WsdlPackageFile
     */
    protected function getPcMilerPackageFile()
    {
        return $this->getPackageFile($this->getPackage()->setId(5));
    }
    /**
     *
     */
    public function testGetServiceClassesPath()
    {
        $package = $this->getPackage();
        $packageFile = $this->getPackageFile($package);
        $ins = new Inspector($packageFile);
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::SERVICES_FOLDER)), $ins->getServiceClassesPath());
        $package->setOptionsValue(Options::SERVICES_FOLDER, 'Services');
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::SERVICES_FOLDER)), $ins->getServiceClassesPath());
    }
    /**
     *
     */
    public function testGetCaptureServiceClasses()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $this->assertContainsOnlyInstancesOf(ReflectionClass::class, $ins->getServiceClasses());
    }
    /**
     *
     */
    public function testGetCaptureStructClass()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $this->assertSame('StructType', $ins->getStructClass('\StructType\AuthHeader')->getNamespaceName());
        $this->assertSame('StructType\AuthHeader', $ins->getStructClass('\StructType\AuthHeader')->getName());
    }
    /**
     *
     */
    public function testGetCaptureServicesOperations()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $methods = array_map(function (Operation $operation) {
            return $operation->getName();
        }, $ins->getServicesOperations());
        $this->assertSame(array(
            'capture',
            'manageJob',
            'manageQueue',
            'notifyCaptureResult',
            'notifyFault',
            'queryJob',
        ), $methods);
    }
    /**
     *
     */
    public function testGetCaptureOperationParameters()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $operation = $ins->getServicesOperation('capture');
        $parameters = $operation->getParameters();
        $this->assertCount(1, $parameters);
        $this->assertContainsOnlyInstancesOf(Parameter::class, $parameters);
        /** @var Parameter $parameter */
        $parameter = $parameters[0];
        $this->assertSame('in', $parameter->getName());
        $this->assertSame('Capture\StructType\CaptureRequestType', $parameter->getType());
        $this->assertSame('Capture\StructType\CaptureRequestType', $parameter->getStructClass()->getName());
        $this->assertTrue($parameter->isStructClass());
        $this->assertFalse($parameter->isEnumClass());
        $this->assertFalse($parameter->isArrayClass());
    }
    /**
     *
     */
    public function testGetHbsdestekServicesOperations()
    {
        $ins = new Inspector($this->getHbsdestekPackageFile());
        $methods = array_map(function (Operation $operation) {
            return $operation->getName();
        }, $ins->getServicesOperations());
        $this->assertSame(array(
            'AddPersonOrgUnits',
            'AuthCheck',
            'AuthMobilApp',
            'CihazLoglariKayit',
            'CreateLoginRequest',
            'EpostaAdresiKontrol',
            'EpostaDigerListele',
            'Get',
            'GetBakiye',
            'GetBirimByID',
            'GetBirimSearch',
            'GetBirimTipleri',
            'GetBirimler',
            'GetBirimlerWithCache',
            'GetGorevlendirmeMaddeleri',
            'GetGorevlendirmePersonel',
            'GetGorevlendirmePersonelSirali',
            'GetIdariGorevTurleri',
            'GetKartlar',
            'GetKurulKomisyonPersonel',
            'GetKurulKomisyonTipleriTanimlariGorevleri',
            'GetKurumKartlari',
            'GetOBSYillar',
            'GetOgrenciListesi',
            'GetPersonelItem',
            'GetPersonelListesi',
            'GetPersonelTakipCihazlari',
            'GetPersonelWithSayfalama',
            'GetPersoneller',
            'GetUnitsById',
            'GetUstFakulteUstBirim',
            'GetWebSiteYoneticileri',
            'GetWebSiteYoneticileriByPersonel',
            'GetYemekListesi',
            'Get_IAS_PERSONEL_GOREVLER',
            'GoogleAccountUpdate',
            'GoogleAddPersonsList',
            'GoogleLdapAddUser',
            'GoogleLdapDeleteUser',
            'GoogleLdapUpdateUser',
            'GoogleOrgUnits',
            'HaliSahaFiyatHesapla',
            'HaliSahaListesiGetir',
            'HaliSahaRezervasyonDetayGetir',
            'HaliSahaRezervasyonListesiGetir',
            'HaliSahaRezervasyonYap',
            'KisiBilgileriGetir',
            'KonferansListesiGetir',
            'KonferansRezervasyonYap',
            'KrediKartiOdemeTransactionIsSuccess',
            'LearnMailAddress',
            'Login',
            'LoginWithMail',
            'LoginWithMailPassword',
            'LoginWithRbis',
            'OdemeYap',
            'OrgUnitsAdd',
            'PasswordRecovery',
            'RebisStatusSet',
            'SaveKrediKartiOdemeLog',
            'SaveKrediKartiOdemeLogWithUygulama',
            'SendMail',
            'SuperAdminChangePassword',
            'TCKimlikNumarayaGorePersonelOgrenciGetir',
            'TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz',
            'TenisKortuListesiGetir',
            'TenisKortuRezervasyonDetayGetir',
            'TenisKortuRezervasyonListesiGetir',
            'TenisKortuRezervasyonYap',
            'UpdateKrediKartiOdemeLog',
            'WebSiteYetkiSorgula',
            'WebSiteYoneticisiEkle',
            'WebSiteYoneticisiSil',
            'WebSiteleriSorgula',
            'WebSiteleriSorgulaWithCache',
            'WebSitelesiIDyeGoreGetir',
            'WebSitesiEkle',
            'WebSitesiGuncelle',
            'WebSitesiSil',
            'WebSitesiSorgulaByUrl',
            'WebSitesiUstUrlGetir',
            'YetkiAl',
        ), $methods);
    }
    /**
     *
     */
    public function testGetPcMilerServicesOperations()
    {
        $ins = new Inspector($this->getPcMilerPackageFile());
        $methods = array_map(function (Operation $operation) {
            return $operation->getName();
        }, $ins->getServicesOperations());
        $this->assertSame(array(
            'AboutService',
            'CreateRouteSyncMessage',
            'GenerateDriveTimePolygon',
            'GetAvoidFavor',
            'GetAvoidFavorSets',
            'GetCustomPlaces',
            'GetETAOutOfRouteReport',
            'GetPoisAlongRoute',
            'GetReports',
            'GetReportsLegacy',
            'GetRoadSpeeds',
            'GetRouteMatrix',
            'GetWeatherAlerts',
            'ImportAvoidFavorSet',
            'ProcessGeocode',
            'ProcessMap',
            'ProcessRadiusSearch',
            'ProcessReverseGeocode',
            'ProcessStates',
            'ReduceTrip',
            'SetAvoidFavor',
            'SetCustomPlaces',
            'SetRoadSpeeds',
        ), $methods);
    }
    /**
     *
     */
    public function testGetCaptureServiceOperationDefined()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $this->assertInstanceOf(Operation::class, $ins->getServicesOperation('capture'));
    }
    /**
     *
     */
    public function testGetCaptureServiceOperationDefinedSoapHeadersDeclarations()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $declarations = $ins->getServicesOperation('capture')->getSoapHeadersDeclarations();
        $this->assertTrue(is_array($declarations));
        $this->assertEmpty($declarations);
    }
    /**
     *
     */
    public function testGetCaptureServiceOperationUndefined()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $this->assertNull($ins->getServicesOperation('capture_'));
    }
    /**
     *
     */
    public function testGetCaptureServiceOperationSoapHeaders()
    {
        $ins = new Inspector($this->getCapturePackageFile());
        $soapHeaders = $ins->getServicesOperationSoapHeaders('capture');
        $this->assertTrue(is_array($soapHeaders));
        $this->assertEmpty($soapHeaders);
    }
    /**
     *
     */
    public function testGetHbsdestekServiceOperationSoapHeaders()
    {
        $ins = new Inspector($this->getHbsdestekPackageFile());
        $soapHeaders = $ins->getServicesOperationSoapHeaders('AddPersonOrgUnits');
        $this->assertTrue(is_array($soapHeaders));
        $this->assertEmpty($soapHeaders);
    }
    /**
     *
     */
    public function testGetPcMilerServiceOperationDefinedSoapHeadersDeclarations()
    {
        $ins = new Inspector($this->getPcMilerPackageFile());
        $declarations = $ins->getServicesOperation('AboutService')->getSoapHeadersDeclarations();
        $this->assertSame(array(
            '- SOAPHeaderNames : AuthHeader',
            '- SOAPHeaderNamespaces : http://pcmiler.alk.com/APIs/v1.0',
            '- SOAPHeaderTypes : \StructType\AuthHeader',
            '- SOAPHeaders : required',
        ), $declarations);
    }
    /**
     *
     */
    public function testGetPcMilerServiceOperationDefinedParsedSoapHeadersDeclarations()
    {
        $ins = new Inspector($this->getPcMilerPackageFile());
        $declarations = $ins->getServicesOperation('AboutService')->getParsedSoapHeadersDeclarations();
        $this->assertSame(array(
            'SOAPHeaderNames' => array(
                'AuthHeader',
            ),
            'SOAPHeaderNamespaces' => array(
                'http://pcmiler.alk.com/APIs/v1.0',
            ),
            'SOAPHeaderTypes' => array(
                '\StructType\AuthHeader',
            ),
            'SOAPHeaders' => array(
                'required',
            ),
        ), $declarations);
    }
    /**
     *
     */
    public function testGetPcMilerServiceOperationSoapHeaders()
    {
        $ins = new Inspector($this->getPcMilerPackageFile());
        $soapHeaders = $ins->getServicesOperationSoapHeaders('AboutService');
        $this->assertNotEmpty($soapHeaders);
        $this->assertContainsOnlyInstancesOf(SoapHeader::class, $soapHeaders);
        /** @var SoapHeader $soapHeader */
        $soapHeader = $soapHeaders[0];
        $this->assertEquals(new SoapHeader($ins, 'AuthHeader', 'http://pcmiler.alk.com/APIs/v1.0', '\StructType\AuthHeader', true), $soapHeader);
        $this->assertSame('StructType', $soapHeader->getClass()->getNamespaceName());
        $this->assertSame('StructType\AuthHeader', $soapHeader->getClass()->getName());
    }
    /**
     *
     */
    public function testGetArrayClassesPath()
    {
        $package = $this->getPackage();
        $packageFile = $this->getPackageFile($package);
        $ins = new Inspector($packageFile);
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::ARRAYS_FOLDER)), $ins->getArrayClassesPath());
        $package->setOptionsValue(Options::SERVICES_FOLDER, 'Services');
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::ARRAYS_FOLDER)), $ins->getArrayClassesPath());
    }
    /**
     *
     */
    public function testGetArrayClasses()
    {
        $ins = new Inspector($this->getHbsdestekPackageFile());
        $this->assertContainsOnlyInstancesOf(ReflectionClass::class, $ins->getArrayClasses());
    }
    /**
     *
     */
    public function testGetStructClassesPath()
    {
        $package = $this->getPackage();
        $packageFile = $this->getPackageFile($package);
        $ins = new Inspector($packageFile);
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::STRUCTS_FOLDER)), $ins->getStructClassesPath());
        $package->setOptionsValue(Options::SERVICES_FOLDER, 'Services');
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::STRUCTS_FOLDER)), $ins->getStructClassesPath());
    }
    /**
     *
     */
    public function testGetStructClasses()
    {
        $ins = new Inspector($this->getHbsdestekPackageFile());
        $this->assertContainsOnlyInstancesOf(ReflectionClass::class, $ins->getStructClasses());
    }
    /**
     *
     */
    public function testGetEnumClassesPath()
    {
        $package = $this->getPackage();
        $packageFile = $this->getPackageFile($package);
        $ins = new Inspector($packageFile);
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::ENUMS_FOLDER)), $ins->getEnumClassesPath());
        $package->setOptionsValue(Options::SERVICES_FOLDER, 'Services');
        $this->assertSame(sprintf('%s/src/%s/', $packageFile->getPackageDir(), $package->getOptionValue(Options::ENUMS_FOLDER)), $ins->getEnumClassesPath());
    }
    /**
     *
     */
    public function testGetEnumClasses()
    {
        $ins = new Inspector($this->getHbsdestekPackageFile());
        $this->assertContainsOnlyInstancesOf(ReflectionClass::class, $ins->getEnumClasses());
    }
    /**
     *
     */
    public function __testReflection()
    {
        fwrite(STDERR, PHP_EOL . sprintf('Start at %s', date('H:i:s', $s = time())));
        $broker = new Broker(new Memory());
        $broker->processDirectory('/var/www/workspace/providr/vendor/wsdltophp/package-paypal');
        fwrite(STDERR, PHP_EOL . sprintf('Process ends at %s during %s seconds', date('H:i:s', time()), time() - $s));
        $class = $broker->getClass('PayPal\StructType\AbstractRequestType');
        foreach ($class->getDirectSubclasses() as $sub) {
            /** @var TokenReflection\ReflectionClass $sub */
            echo PHP_EOL . $sub->getName();
        }
    }
    /**
     *
     */
    public function getParameters(ReflectionMethod $method, $broker, $indent)
    {
        foreach ($method->getParameters() as $parameter) {
            /** @var \TokenReflection\ReflectionParameter $parameter */
            echo PHP_EOL . (str_repeat("\t", $indent)) . $parameter->getName() . ' - ' . $parameter->getClassName();
            $parameterClass = $broker->getClass($parameter->getClassName());
            if ($parameterClass && $parameterClass->hasMethod('__construct')) {
                $this->getProperties($parameterClass, $broker, $indent);
            } else {
                echo $parameter->getType() . ' - ' . json_encode($parameter->getDefaultValue()) . ' - ' . json_encode($parameter->getAnnotations());
            }
        }
    }
    /**
     *
     */
    public function getProperties(ReflectionClass $class, Broker $broker, $indent)
    {
        foreach ($class->getProperties() as $property) {
            /** @var \TokenReflection\ReflectionProperty $property */
            echo PHP_EOL . (str_repeat("\t", $indent)) . $property->getName() . ' - ' . json_encode($property->getAnnotation('var'));
            $vars = str_replace('[]', '', $property->getAnnotation('var'));
            $setProperty = 'set' . ucfirst($property->getName());
            $setPropertyMethod = $class->hasMethod($setProperty) ? $class->getMethod($setProperty) : null;
            $uses = $setPropertyMethod ? $setPropertyMethod->getAnnotation('uses') : null;
            if (!is_array($vars)) {
                $vars = array(
                    $vars,
                );
            }
            foreach ($vars as $var) {
                if ($broker->hasClass($var)) {
                    $this->getProperties($broker->getClass($var), $broker, $indent + 1);
                } else {
                    echo ' - ' . $var;
                }
            }
            if (is_array($uses)) {
                foreach ($uses as $use) {
                    echo PHP_EOL . (str_repeat("\t", $indent + 1)) . $use;
                    if (stripos($use, '::valueIsValid') > 0) {
                        $parts = explode('::', $use);
                        $className = implode('', array_slice($parts, 0, 1));
                        $constants = $broker->getClass($className)->getConstants();
                        asort($constants);
                        foreach ($constants as $constant) {
                            echo PHP_EOL . (str_repeat("\t", $indent + 2)) . $constant;
                        }
                    }
                }
            }
        }
    }
}
