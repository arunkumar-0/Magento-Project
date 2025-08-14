<?php
namespace Arun\HelloWorld\Plugin;

use Magento\Framework\Message\ManagerInterface;
use Arun\HelloWorld\Controller\form\Save;

class FormSavePlugin
{
    /**
     * @var ManagerInterface
     */
    protected $messageManager;

    public function __construct(ManagerInterface $messageManager)
    {
        $this->messageManager = $messageManager;
    }

    public function beforeExecute(Save $subject)
    {
        file_put_contents(BP . '/var/log/plugin_check.log', "BEFORE PLUGIN RAN\n", FILE_APPEND);
    }

    public function afterExecute(Save $subject, $result)
    {
        file_put_contents(BP . '/var/log/plugin_check.log', "AFTER PLUGIN RAN\n", FILE_APPEND);
        
        $this->messageManager->addSuccessMessage('✅ Plugin executed and this specific task');

        return $result;
    }



    public function aroundExecute(Save $subject, callable $proceed)
    {
        file_put_contents(BP . '/var/log/plugin_check.log', "AROUND PLUGIN STARTED\n", FILE_APPEND);

       
        $result = $proceed();

        file_put_contents(BP . '/var/log/plugin_check.log', "AROUND PLUGIN ENDED\n", FILE_APPEND);

        $this->messageManager->addSuccessMessage('✅ Around plugin executed successfully.');

        return $result;
    }
}