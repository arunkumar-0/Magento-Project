<?php
namespace Arun\HelloWorld\Controller\Index;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
class config extends Action
{
   protected $resultPageFactory;
   protected $scopeConfig;
   public function __construct(
       Context $context,
       PageFactory $resultPageFactory,
       ScopeConfigInterface $scopeConfig
   ) {
       $this->resultPageFactory = $resultPageFactory;
       $this->scopeConfig = $scopeConfig;
       parent::__construct($context);
   }
   public function execute()
   {
       $resultPage = $this->resultPageFactory->create();
       $enable = $this->scopeConfig->getValue('helloworld/general/enable', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
       $text = $this->scopeConfig->getValue('helloworld/general/display_title', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
       $description = $this->scopeConfig->getValue('helloworld/general/display_description', \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
       echo "Enable: " . ($enable ? 'Yes' : 'No') . "<br>";
       echo "Display Title: " . $text. "<br>";
       echo "Display Description: " . $description;
       return;
   }
}