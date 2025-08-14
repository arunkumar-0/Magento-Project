<?php
namespace EMP2407384\GridForm\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;

class Add extends Action
{
    const ADMIN_RESOURCE = 'EMP2407384_GridForm::grid';
    public function execute()
    {
        // Load the layout for the admin grid form
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->getConfig()->getTitle()->prepend(__('Add New Item'));

        // Render the layout
        return $resultPage;
    }
}