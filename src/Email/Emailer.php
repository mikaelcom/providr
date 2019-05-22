<?php

namespace App\Email;

use App\Entity\Email;
use Doctrine\Common\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManager;
use App\Repository\EmailRepository;
use FOS\UserBundle\Model\UserInterface;
use Swift_Mailer;
use Swift_Message;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

class Emailer
{
    const ADMIN_EMAIL = 'support@providr.io';

    /**
     * @var string
     */
    private $fromEmail;

    /**
     * @var string
     */
    private $fromName;

    /**
     * @var ManagerRegistry
     */
    private $registry;

    /**
     * @var Environment
     */
    private $twig;

    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * @var Swift_Mailer
     */
    private $mailer;

    public function __construct(
        string $fromEmail,
        string $fromName,
        ManagerRegistry $registry,
        Environment $twig,
        TranslatorInterface $translator,
        Swift_Mailer $mailer
    )
    {
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
        $this->registry = $registry;
        $this->twig = $twig;
        $this->translator = $translator;
        $this->mailer = $mailer;
    }

    /**
     * @param string        $recipient
     * @param string        $subject
     * @param string        $tpl
     * @param array         $values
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
    public function sendTplNow($recipient, $subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $this->twig->render($tpl, $values), $user), true);
    }

    /**
     * @param string        $recipient
     * @param string        $subject
     * @param string        $content
     * @param UserInterface $user
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function sendNow($recipient, $subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $content, $user), true);
    }

    /**
     * @param string        $recipient
     * @param string        $subject
     * @param string        $tpl
     * @param array         $values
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
    public function sendTplLater($recipient, $subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $this->twig->render($tpl, $values), $user), false);
    }

    /**
     * @param string        $subject
     * @param string        $tpl
     * @param array         $values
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
    public function sendAdminTplLater($subject, $tpl, array $values, UserInterface $user = null)
    {
        return $this->send($this->getEmail(self::ADMIN_EMAIL, $subject, $this->twig->render($tpl, $values), $user), false);
    }

    /**
     * @param string        $recipient
     * @param string        $subject
     * @param string        $content
     * @param UserInterface $user
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function sendLater($recipient, $subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail($recipient, $subject, $content, $user), false);
    }

    /**
     * @param string        $subject
     * @param string        $content
     * @param UserInterface $user
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function sendAdminLater($subject, $content, UserInterface $user = null)
    {
        return $this->send($this->getEmail(self::ADMIN_EMAIL, $subject, $content, $user), false);
    }

    /**
     * @param Email $email
     * @param bool  $now
     *
     * @return bool
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function send(Email $email, $now = false)
    {
        /**
         * @var EmailRepository
         */
        $repository = $this->registry->getRepository(Email::class);
        /**
         * @var EntityManager
         */
        $em = $this->registry->getManager();
        $em->persist($email);
        $em->flush();
        if ($now) {
            /**
             * Send.
             *
             * @var Swift_Mime_MimePart
             */
            $message = (new Swift_Message())->setSubject($email->getSubject())
                ->setFrom($this->fromEmail, $this->fromName)
                ->setTo($email->getRecipient())
                ->setBody($email->getContent(), 'text/html');
            /**
             * @var bool
             */
            $sent = $this->mailer->send($message);
            if ($sent) {
                return $repository->markAsSent($email);
            }

            return $sent;
        }

        return true;
    }

    /**
     * @param string        $recipient
     * @param string        $subject
     * @param string        $content
     * @param UserInterface $user
     *
     * @return Email
     */
    protected function getEmail($recipient, $subject, $content, ?UserInterface $user = null)
    {
        return (new Email())
            ->setRecipient($recipient)
            ->setSubject($this->translator->trans($subject))
            ->setContent($content)
            ->setUser($user);
    }
}
