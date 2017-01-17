<?php

namespace AppBundle\Command;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Doctrine\Common\Collections\ArrayCollection;

class SendEmailsCommand extends AbstractCommand
{
    /**
     * @var ArrayCollection|Email[] $emails
     */
    private $emails;
    /**
     * {@inheritDoc}
     * @see \Symfony\Component\Console\Command\Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:send:emails')->setDescription('Send providr\'s emails');
    }
    /**
     * @see \Sdc\AppBundle\Command\Command::execute()
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        parent::execute($input, $output);
        $output->writeln(__METHOD__);
        $this->loadEmails()->sendEmails();
    }
    /**
     * @return SendEmailsCommand
     */
    protected function loadEmails()
    {
        $this->emails = $this->getEmailRepository()->findUnsetEmails();
        return $this;
    }
    /**
     * @return SendEmailsCommand
     */
    protected function sendEmails()
    {
        $this->writeln(sprintf("\tAbout to send %d email(s)", count($this->emails)));
        $emailer = $this->getEmailSender();
        foreach ($this->emails as $email) {
            $emailer->send($email, true);
        }
        return $this;
    }
}
