<?php
namespace Arun\HelloWorld\Controller\form;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Arun\HelloWorld\Model\ContactFactory;
use Magento\Framework\Controller\Result\RedirectFactory;

class Save extends Action
{
    protected $contactFactory;
    protected $resultRedirectFactory;
    protected $_objectManager;

    public function __construct(Context $context, ContactFactory $contactFactory, RedirectFactory $resultRedirectFactory)
    {
        $this->_objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $this->contactFactory = $contactFactory;
        $this->resultRedirectFactory = $resultRedirectFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $post = $this->getRequest()->getPostValue();

        if ($post) {
            $this->_eventManager->dispatch('form_save_before', ['post' => $post]);
          

            $model = $this->contactFactory->create();
            $model->setData($post);
            $model->save();
        }

        if (!empty($post['name'])) {
            $firstname = $post['name'];

            $customer = $this->_objectManager->create(\Magento\Customer\Model\Customer::class);
            $customer->setFirstname($firstname);
            $output = $customer->getFirstname(); // plugin will affect this

            // Add success message
            $this->messageManager->addSuccessMessage("Form Submitted! Original Value: {$firstname}, Plugin Modified Value: {$output}");

            // Redirect to a page where the message can be displayed
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setUrl($this->_url->getUrl('helloworld/form/index'));
            return $resultRedirect;
        } else {
            $this->messageManager->addErrorMessage('No data submitted.');
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setUrl($this->_url->getUrl('helloworld/form/index'));
            return $resultRedirect;
        }
    }
}