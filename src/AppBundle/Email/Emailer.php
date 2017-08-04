<?php

namespace AppBundle\Email;

use AppBundle\Entity\Email;
use AppBundle\Entity\User;
use Symfony\Component\DependencyInjection\Container;
use Doctrine\ORM\EntityManager;
use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Repository\EmailRepository;
use FOS\UserBundle\Model\UserInterface;

class Emailer
{
    const ADMIN_EMAIL = 'delsol.mikael@gmail.com';
    /**
     * @var Container $container
     */
    private $container;
    /**
     * @var Registry $registry
     */
    private $registry;
    /**
     * @param Container $container
     * @param Registry $registry
     */
    public function __construct(Container $container, Registry $registry)
    {
        $this->container = $container;
        $this->registry = $registry;
    }
    /**
     * @throws \Swift_TransportException
     * @param string $recipient
     * @param string $subject
     * @param string $tpl
     * @param array $values
     * @param UserInterface $user
     * @return bool
     */
    public function sendTplNow($recipient, $subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $this->container->get('templating')->render($tpl, $values), $user), true);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $recipient
     * @param string $subject
     * @param string $content
     * @param UserInterface $user
     * @return bool
     */
    public function sendNow($recipient, $subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $content, $user), true);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $recipient
     * @param string $subject
     * @param string $tpl
     * @param array $values
     * @param UserInterface $user
     * @return bool
     */
    public function sendTplLater($recipient, $subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $this->container->get('templating')->render($tpl, $values), $user), false);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $subject
     * @param string $tpl
     * @param array $values
     * @param UserInterface $user
     * @return bool
     */
    public function sendAdminTplLater($subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail(self::ADMIN_EMAIL, $subject, $this->container->get('templating')->render($tpl, $values), $user), false);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $recipient
     * @param string $subject
     * @param string $content
     * @param UserInterface $user
     * @return bool
     */
    public function sendLater($recipient, $subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $content, $user), false);
    }
    /**
     * @throws \Swift_TransportException
     * @param string $subject
     * @param string $content
     * @param UserInterface $user
     * @return bool
     */
    public function sendAdminLater($subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail(self::ADMIN_EMAIL, $subject, $content, $user), false);
    }
    /**
     * @throws \Swift_TransportException
     * @param Email $email
     * @return bool
     */
    public function send(Email $email, $now = false)
    {
        /**
         * @var EmailRepository $repository
         */
        $repository = $this->registry->getRepository('AppBundle:Email');
        /**
         * @var EntityManager $em
         */
        $em = $this->registry->getManager();
        $em->persist($email);
        $em->flush();
        if ($now) {
            /**
             * Send
             * @var Swift_Mime_MimePart $message
             */
            $message = \Swift_Message::newInstance()->setSubject($email->getSubject())
                ->setFrom($this->container->getParameter('email.from_email'), $this->container->getParameter('email.from_name'))
                ->setTo($email->getRecipient())
                ->setBody($email->getContent(), 'text/html');
            /**
             * @var bool $sent
             */
            $sent = $this->container->get('mailer')->send($message);
            if ($sent) {
                return $repository->markAsSent($email);
            }
            return $sent;
        }
        return true;
    }
    /**
     * @param string $recipient
     * @param string $subject
     * @param string $content
     * @param UserInterface $user
     * @return \AppBundle\Entity\Email
     */
    protected function getEmail($recipient, $subject, $content, UserInterface $user = null)
    {
        $email = new Email();
        return $email->setRecipient($recipient)->setSubject($this->container->get('translator')
            ->trans($subject))
            ->setContent($content)
            ->setUser($user);
    }
}
