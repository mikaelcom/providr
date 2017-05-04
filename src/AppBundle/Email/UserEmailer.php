<?php

namespace AppBundle\Email;

use AppBundle\Entity\WsdlPackage;
use FOS\UserBundle\Mailer\MailerInterface;
use FOS\UserBundle\Model\UserInterface;
use AppBundle\Entity\Wsdl;

class UserEmailer extends Emailer implements MailerInterface
{
    /**
     * @throws \Swift_TransportException
     * @param User $user
     * @return boolean
     */
    public function sendCreatedAccountEmail(UserInterface $user)
    {
        return $this->sendTplLater($user->getEmail(), 'email.user.account.created', 'AppBundle:Email:created_user_account.html.twig', array(
            'user' => $user,
        ), $user);
    }
    /**
     * @throws \Swift_TransportException
     * @param WsdlPackage $package
     * @return boolean
     */
    public function sendGeneratedPackageEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('AppBundle:Email:generated_package.html.twig', 'email.package.generated', $package);
    }
    /**
     * @throws \Swift_TransportException
     * @param WsdlPackage $package
     * @return boolean
     */
    public function sendFailedPackageGenerationEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('AppBundle:Email:failed_package_generation.html.twig', 'email.package.failed_generation', $package);
    }
    /**
     * @throws \Swift_TransportException
     * @param WsdlPackage $package
     * @return boolean
     */
    public function sendUpdateWsdlContentEmail(WsdlPackage $package)
    {
        return $this->sendPackageEmail('AppBundle:Email:wsdl_content_update_detected.html.twig', 'email.wsdl.updated_content', $package);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $tpl
     * @param string $subject
     * @param WsdlPackage $package
     * @return boolean
     */
    protected function sendPackageEmail($tpl, $subject, WsdlPackage $package)
    {
        $wsdlVersion = $package->getWsdlVersion();
        $wsdl = $wsdlVersion->getWsdl();
        $user = $wsdl->getUser();
        $values = array(
            'user' => $user,
            'wsdl' => $wsdl,
            'version' => $wsdlVersion,
            'package' => $package,
        );
        return $this->sendTplLater($user->getEmail(), $subject, $tpl, $values, $user);
    }
    /**
     * @see \FOS\UserBundle\Mailer::sendConfirmationEmailMessage()
     */
    public function sendConfirmationEmailMessage(UserInterface $user)
    {
        throw new \BadMethodCallException();
    }
    /**
     * @see \FOS\UserBundle\Mailer::sendResettingEmailMessage()
     */
    public function sendResettingEmailMessage(UserInterface $user)
    {
        return $this->sendTplNow($user->getEmail(), 'email.user.password.reset', 'AppBundle:Email:reset_password.html.twig', array(
            'user' => $user,
        ), $user);
    }
}
