<?php
namespace AppBundle\Email;

use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\User;

class UserEmailer extends Emailer
{
    /**
     * @throws \Swift_TransportException
     * @param User $user
     * @return boolean
     */
    public function sendCreatedAccountEmail(User $user)
    {
        return $this->sendTplLater($user->getEmail(), 'email.user.account.created', 'AppBundle:Email:created_user_account.html.twig', array(
            'user' => $user
        ));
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
            'package' => $package
        );
        return $this->sendTplLater($user->getEmail(), $subject, $tpl, $values, $user);
    }
}
