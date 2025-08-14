<?php
namespace Arun\HelloWorld\Controller\Form1Plugin;
 
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
 
class Index extends Action
{
    protected $_objectManager;
 
    public function __construct(Context $context)
    {
        parent::__construct($context);
        $this->_objectManager = \Magento\Framework\App\ObjectManager::getInstance();
    }
 
    public function execute()
    {
        // Create customer model instance
        $customer = $this->_objectManager->create(\Magento\Customer\Model\Customer::class);
 
        // Set first name to test plugin
        $customer->setFirstname("Arun");
 
        // Call getFirstname() => plugins will run here!
        $name = $customer->getFirstname();
 
        // Output result
        echo "<h2>Plugin Triggered from Form/Index</h2>";
        echo "<p>Name returned: " . $name . "</p>";
        exit;
    }
}
 