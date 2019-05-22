<?php

namespace App\Command;

use App\Email\Emailer;
use Doctrine\Common\Persistence\ManagerRegistry;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Command\Command;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class SendEmailsCommand extends AbstractCommand
{
    /**
     * @var ArrayCollection|Email[]
     */
    private $emails;

    /**
     * @var Emailer
     */
    private $emailer;

    public function __construct(
        EventDispatcherInterface $eventDispatcher,
        ManagerRegistry $registry,
        string $env,
        Emailer $emailer,
        $name = null
    )
    {
        parent::__construct($eventDispatcher, $registry, $env, $name);
        $this->emailer = $emailer;
    }

    /**
     * {@inheritdoc}
     *
     * @see Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:send:emails')->setDescription('Send providr\'s emails');
    }

    /**
     * @param InputInterface  $input
     * @param OutputInterface $output
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     *
     * @see Command::execute()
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
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    protected function sendEmails()
    {
        $this->writeln(sprintf("\tAbout to send %d email(s)", count($this->emails)));
        foreach ($this->emails as $email) {
            $this->emailer->send($email, true);
        }

        return $this;
    }
}
