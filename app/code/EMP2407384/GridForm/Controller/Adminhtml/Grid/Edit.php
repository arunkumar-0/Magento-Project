<?php
namespace EMP2407384\GridForm\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;
use EMP2407384\GridForm\Model\ContactFactory;
use Magento\Framework\Registry;

class Edit extends Action
{
    const ADMIN_RESOURCE = 'EMP2407384_GridForm::edit';
    protected $resultPageFactory;
    protected $contactFactory;
    protected $coreRegistry;


    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        ContactFactory $contactFactory,
        Registry $coreRegistry
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->contactFactory = $contactFactory;
        $this->coreRegistry = $coreRegistry;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('user_id'); // or 'entity_id' if you use that as primary key
        $model = $this->contactFactory->create();

        if($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This record no longer exists.'));
                return $this->_redirect('*/*/');
            }
        }

        // Load the layout for the admin grid form
        $this->coreRegistry->register('formmodule_grid_data', $model);
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('Edit Record'));

        return $resultPage;
    }
}