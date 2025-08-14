<?php
namespace Arun\HelloWorld\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;
class LogRequest implements ObserverInterface
{

    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }


    public function execute(Observer $observer)
    {
        $controller = $observer->getEvent()->getControllerAction();
        $this->logger->info('Predispatch request: '.get_class($controller) . $controller->getRequest()->getMethod());
    }
}