<?php
namespace Arun\HelloWorld\Controller\LoggedIn;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Customer\Model\Session;
use Magento\Framework\Controller\Result\RedirectFactory;

class Index extends Action
{
    protected $resultPageFactory;
    protected $customerSession;
    protected $resultRedirectFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Session $customerSession,
        RedirectFactory $resultRedirectFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->customerSession = $customerSession;
        $this->resultRedirectFactory = $resultRedirectFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        // Check if the user is logged in
        if (!$this->customerSession->isLoggedIn()) {
            // Redirect to the login page if not logged in
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('helloworld/loggedin/index');
            return $resultRedirect;
        }

        // Render the logged-in page if the user is logged in
        return $this->resultPageFactory->create();
    }
}