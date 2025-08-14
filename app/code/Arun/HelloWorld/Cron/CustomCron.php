<?php
namespace Arun\HelloWorld\Cron;
 
use Psr\Log\LoggerInterface;
 
class CustomCron
{
    protected $logger;
 
    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }
 
    public function execute()
    {
        $dayOfWeek = date('l'); 
 
        if ($dayOfWeek === 'Monday') {
            $this->logger->info('Cron Job executed successfully on Monday');
        } else {
            $this->logger->info("It's $dayOfWeek — Cron skipped ");
        }
 
        return $this;
    }
}