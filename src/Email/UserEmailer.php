<?php

namespace App\Email;

use App\Entity\WsdlPackage;
use BadMethodCallException;
use FOS\UserBundle\Mailer\MailerInterface;
use FOS\UserBundle\Model\UserInterface;

class UserEmailer extends Emailer implements MailerInterface
{
    /**
     * @param UserInterface $user
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function sendCreatedAccountEmail(UserInterface $user)
    {
        return $this->sendTplLater($user->getEmail(), 'email.user.account.created', 'Email/created_user_account.html.twig', [
            'user' => $user,
        ], $user);
    }

    /**
     * @param WsdlPackage $package
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function sendGeneratedPackageEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('Email/generated_package.html.twig', 'email.package.generated', $package);
    }

    /**
     * @param WsdlPackage $package
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function sendFailedPackageGenerationEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('Email/failed_package_generation.html.twig', 'email.package.failed_generation', $package);
    }

    /**
     * @param WsdlPackage $package
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function sendUpdateWsdlContentEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('Email/wsdl_content_update_detected.html.twig', 'email.wsdl.updated_content', $package);
    }

    /**
     * @param string      $tpl
     * @param string      $subject
     * @param WsdlPackage $package
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    protected function sendPackageEmail($tpl, $subject, WsdlPackage $package)
    {
        $wsdlVersion = $package->getWsdlVersion();
        $wsdl = $wsdlVersion->getWsdl();
        $user = $wsdl->getUser();
        $values = [
            'user' => $user,
            'wsdl' => $wsdl,
            'version' => $wsdlVersion,
            'package' => $package,
        ];

        return $this->sendTplLater($user->getEmail(), $subject, $tpl, $values, $user);
    }

    /**
     * @see \FOS\UserBundle\Mailer::sendConfirmationEmailMessage()
     *
     * @param UserInterface $user
     */
    public function sendConfirmationEmailMessage(UserInterface $user)
    {
        throw new BadMethodCallException();
    }

    /**
     * @param UserInterface $user
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     *
     * @see \FOS\UserBundle\Mailer::sendResettingEmailMessage()
     */
    public function sendResettingEmailMessage(UserInterface $user)
    {
        return $this->sendTplNow($user->getEmail(), 'email.user.password.reset', 'Email/reset_password.html.twig', [
            'user' => $user,
        ], $user);
    }
}
