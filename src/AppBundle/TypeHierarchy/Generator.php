<?php

namespace AppBundle\TypeHierarchy;

use AppBundle\File\WsdlPackageFile;

/**
 * The generator takes as parameter the PackageFile from which we must generate the TypeHierarchy definition.
 * In addition, it takes care of detecting the service type classes and their parameters.
 * Do to so, the generator must:
 * - browse the enumeration classes as they don't inherit from any class, so we mainly store the classes and their constants
 * - browse the array classes:
 *  - store the class definition
 *  - store the class name in a unique storage for further usage
 * - browse the struct classes
 *  - store the class definition
 *  - store the class name in a unique storage for further usage
 *  - store the fact that the class is an abstract class or not
 *  - store the fact that the abstract class has descending classes
 */
class Generator
{
    /**
     * @var WsdlPackageFile $packageFile
     */
    protected $packageFile;
}
