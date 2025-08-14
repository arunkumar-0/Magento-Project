<?php

namespace Arun\HelloWorld\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Message\ManagerInterface ;

class PrintMessage implements ObserverInterface
{    
    public function __construct(protected ManagerInterface  $messageManager)
    {
        
    }   
	public function execute(Observer $observer)
	{

		// $displayText = $observer->getData('mp_text');
		// echo $displayText->getText() . " - Event </br>";
		// $displayText->setText('Execute event successfully.');

		// return $this;
        $this->messageManager->addSuccessMessage('Observer executed successfully!');
	}
}
