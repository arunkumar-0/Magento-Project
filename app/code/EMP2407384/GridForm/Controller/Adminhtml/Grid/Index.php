<?php
namespace EMP2407384\GridForm\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action{
        const ADMIN_RESOURCE = 'EMP2407384_GridForm::grid';
        protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;  
    }

    public function execute(){
        $resultPage = $this->resultPageFactory->create();
        
        //this is matched with menu.xml i'd field , tells which menu item is active
        $resultPage->setActiveMenu('EMP2407384_GridForm::grid');
        $resultPage->getConfig()->getTitle()->prepend(__('Demo Grid'));
        return $resultPage;
    }
}