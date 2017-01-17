<?php

namespace AppBundle\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Event\ConsoleExceptionEvent;
use Symfony\Component\Console\Event\ConsoleTerminateEvent;

class ConsoleListener
{
    private $logger;
    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }
    public function onConsoleException(ConsoleExceptionEvent $event)
    {
        $command = $event->getCommand();
        $exception = $event->getException();
        $message = sprintf('%s: %s (uncaught exception) at %s line %s while running console command `%s`', get_class($exception), $exception->getMessage(), $exception->getFile(), $exception->getLine(), $command->getName());
        fwrite(STDERR, sprintf('%s: %s error on console', __METHOD__, $message));
        $this->logger->error($message, array(
            'exception' => $exception,
        ));
    }
    public function onConsoleTerminate(ConsoleTerminateEvent $event)
    {
        $statusCode = $event->getExitCode();
        $command = $event->getCommand();
        if ($statusCode === 0) {
            return;
        }
        if ($statusCode > 255) {
            $statusCode = 255;
            $event->setExitCode($statusCode);
        }
        fwrite(STDERR, sprintf('%s: %s error on execution', __METHOD__, $command->getName()));
        $this->logger->warning(sprintf('Command `%s` exited with status code %d', $command->getName(), $statusCode));
    }
}
