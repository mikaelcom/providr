<?php

namespace App\Command;

use App\Entity\User;
use App\Event\DeleteUserEvent;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Command\Command;
use App\Entity\Wsdl;
use App\Entity\WsdlVersion;
use App\Entity\WsdlPackage;
use App\Event\DeletePackageEvent;
use App\Event\DeleteVersionEvent;
use App\Event\DeleteWsdlEvent;

class DeleteDataCommand extends AbstractCommand
{
    /**
     * {@inheritdoc}
     *
     * @see Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:delete:data')->setDescription('Delete providr\'s data');
    }

    /**
     * @param InputInterface  $input
     * @param OutputInterface $output
     *
     * @see Command::execute()
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        parent::execute($input, $output);
        $output->writeln(__METHOD__);
        $this
            ->deleteWsdls()
            ->deleteVersions()
            ->deletePackages()
            ->deleteUsers();
    }

    /**
     * @return DeleteDataCommand
     */
    protected function deletePackages()
    {
        foreach ($this->getWsdlPackageRepository()->findPackagesToDelete() as $package) {
            $this->deletePackage($package);
        }

        return $this;
    }

    /**
     * @param WsdlPackage $package
     *
     * @return DeleteDataCommand
     */
    protected function deletePackage(WsdlPackage $package)
    {
        $this->writeln(sprintf("\tDeleting package #%d named %s", $package->getId(), $package->getName()));
        $this->dispatchEvent(DeletePackageEvent::NAME, new DeletePackageEvent($package));

        return $this;
    }

    /**
     * @return DeleteDataCommand
     */
    protected function deleteVersions()
    {
        foreach ($this->getWsdlVersionRepository()->findVersionsToDelete() as $version) {
            $this->deleteVersion($version);
        }

        return $this;
    }

    /**
     * @param WsdlVersion $version
     *
     * @return DeleteDataCommand
     */
    protected function deleteVersion(WsdlVersion $version)
    {
        $this->writeln(sprintf("\tDeleting version #%d named %s", $version->getId(), $version->getName()));
        $this->dispatchEvent(DeleteVersionEvent::NAME, new DeleteVersionEvent($version));

        return $this;
    }

    /**
     * @return DeleteDataCommand
     */
    protected function deleteWsdls()
    {
        foreach ($this->getWsdlRepository()->findWsdlsToDelete() as $wsdl) {
            $this->deleteWsdl($wsdl);
        }

        return $this;
    }

    /**
     * @param Wsdl $wsdl
     *
     * @return DeleteDataCommand
     */
    protected function deleteWsdl(Wsdl $wsdl)
    {
        $this->writeln(sprintf("\tDeleting wsdl #%d named %s", $wsdl->getId(), $wsdl->getName()));
        $this->dispatchEvent(DeleteWsdlEvent::NAME, new DeleteWsdlEvent($wsdl));

        return $this;
    }

    /**
     * @return DeleteDataCommand
     */
    protected function deleteUsers()
    {
        foreach ($this->getUserRepository()->findUsersToDelete() as $user) {
            $this->deleteUser($user);
        }

        return $this;
    }

    /**
     * @param User $user
     *
     * @return DeleteDataCommand
     */
    protected function deleteUser(User $user)
    {
        $this->writeln(sprintf("\tDeleting User #%d named %s", $user->getId(), $user->getFullName()));
        $this->dispatchEvent(DeleteUserEvent::NAME, new DeleteUserEvent($user));

        return $this;
    }
}
