<?php
namespace EMP2407384\GridForm\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;
use Magento\Ui\Component\MassAction\Filter;
use EMP2407384\GridForm\Model\ResourceModel\Contact\CollectionFactory;
use Magento\Framework\Controller\ResultFactory;

class MassDelete extends Action{

    protected $filter;
    protected $collectionFactory;

    public function __construct(
        Action\Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
    }

    public function execute(){
    try{
        $collection = $this->filter->getCollection($this->collectionFactory->create());
        $deletedCount = 0;

        foreach ($collection as $item) {
            
                $item->delete();
                $deletedCount++;
            
        }
        $this->messageManager->addSuccessMessage(__('A total of %1 record(s) have been deleted.', $deletedCount));
    } catch (\Exception $e) {
        $this->messageManager->addErrorMessage(__('An error occurred while deleting records: %1', $e->getMessage()));
    }

        return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT)->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('EMP2407384_GridForm::delete');
    }
}
