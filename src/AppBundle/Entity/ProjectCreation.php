<?php
namespace AppBundle\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use AppBundle\Validator\Constraints;
use WsdlToPhp\PackageGenerator\Generator\Generator;
use AppBundle\Generator\Options;

/**
 *
 */
class ProjectCreation
{
    /**
     * @Assert\NotBlank(message="project.name")
     * @var string
     */
    public $name;
    /**
     * @var bool
     */
    public $updateDetection = false;
    /**
     * @Assert\Url(message="project.uri.invalid")
     * @Constraints\NoLocalhost(message="project.uri.localhost")
     * @Constraints\NoWindows(description="project.uri.windows.description",operation="project.uri.windows.operation")
     * @var string
     */
    public $uri;
    /**
     * @Constraints\Xml
     * @var string
     */
    public $content;
    /**
     * @Assert\File(mimeTypes={"application/xml","application/zip"})
     * @var string $file
     */
    public $file;
    public $optionCategory;
    public $optionGatherMethods;
    public $optionGenericConstantsNames;
    public $optionGenerateTutorialFile;
    public $optionAddComments;
    public $optionNamespacePrefix;
    public $optionValidation;
    public $optionPrefix;
    public $optionSuffix;
    public $optionBasicLogin;
    public $optionBasicPassword;
    /**
     * @Assert\NotBlank(message="project.structs_folder")
     * @var string
     */
    public $optionStructsFolder;
    /**
     * @Assert\NotBlank(message="project.arrays_folder")
     * @var string
     */
    public $optionArraysFolder;
    /**
     * @Assert\NotBlank(message="project.enums_folder")
     * @var string
     */
    public $optionEnumsFolder;
    /**
     * @Assert\NotBlank(message="project.services_folder")
     * @var string
     */
    public $optionServicesFolder;
    public static function getAllowedOptions()
    {
        $optionsInstance = Options::instance(self::getDefaultOptionsFilePath());
        $options = $optionsInstance->toFullArray();
        return array(
            Options::CATEGORY => $options[Options::CATEGORY],
            Options::GATHER_METHODS => $options[Options::GATHER_METHODS],
            Options::GENERIC_CONSTANTS_NAME => $options[Options::GENERIC_CONSTANTS_NAME],
            Options::GENERATE_TUTORIAL_FILE => $options[Options::GENERATE_TUTORIAL_FILE],
            Options::ADD_COMMENTS => $options[Options::ADD_COMMENTS],
            Options::NAMESPACE_PREFIX => $options[Options::NAMESPACE_PREFIX],
            Options::VALIDATION => $options[Options::VALIDATION],
            Options::PREFIX => $options[Options::PREFIX],
            Options::SUFFIX => $options[Options::SUFFIX],
            Options::BASIC_LOGIN => $options[Options::BASIC_LOGIN],
            Options::BASIC_PASSWORD => $options[Options::BASIC_PASSWORD],
            Options::STRUCTS_FOLDER => $options[Options::STRUCTS_FOLDER],
            Options::ARRAYS_FOLDER => $options[Options::ARRAYS_FOLDER],
            Options::ENUMS_FOLDER => $options[Options::ENUMS_FOLDER],
            Options::SERVICES_FOLDER => $options[Options::SERVICES_FOLDER]
        );
    }
    public static function getDefaultOptionsFilePath()
    {
        $reflection = new \ReflectionClass(Generator::class);
        $path = pathinfo($reflection->getFileName());
        $path = realpath($path['dirname'] . '/../../');
        return sprintf('%s/wsdltophp.yml.dist', $path);
    }
    public function isDisplayable($name)
    {
        return in_array($name, self::getAllowedOptions(), true);
    }
    public static function isRequired($name)
    {
        return in_array($name, array(
            Options::STRUCTS_FOLDER,
            Options::ARRAYS_FOLDER,
            Options::ENUMS_FOLDER,
            Options::SERVICES_FOLDER
        ), true);
    }
    /**
     * @param string $option
     * @return string
     */
    public static function getOptionField($option)
    {
        return sprintf('option%s', str_replace(' ', '', ucwords(str_replace('_', ' ', $option))));
    }
    /**
     * @return string[]
     */
    public function optionsToArray()
    {
        $options = self::getAllowedOptions();
        $array = array();
        foreach (array_keys($options) as $name) {
            $array[$name] = $this->{self::getOptionField($name)};
        }
        return $array;
    }
    /**
     * @return Wsdl
     */
    public function hydrateWsdl()
    {
        $wsdl = new Wsdl();
        $wsdl->setName($this->name)
            ->setUpdateDetection($this->updateDetection)
            ->setOptions($this->optionsToArray());
        if (!empty($this->uri)) {
            $wsdl->setUri($this->uri);
        } elseif (!empty($this->content)) {
            $wsdl->setContent($this->content);
        } elseif (!empty($this->file)) {
            $wsdl->setFile($this->file);
        }
        return $wsdl;
    }
}
