<?php
namespace EMP2407384\GridForm\Controller\Adminhtml\Grid;
 
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use EMP2407384\GridForm\Model\ContactFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Controller\Result\JsonFactory;
use EMP2407384\GridForm\Model\Validator\FormDataValidator;
 

class Save extends Action
{
    protected $contactFactory;
    protected $resultJsonFactory;
    protected $resultRedirectFactory;
    protected $formDataValidator;

    public function __construct(
        Context $context,
        ContactFactory $contactFactory,
        JsonFactory $resultJsonFactory,
        RedirectFactory $resultRedirectFactory,
        FormDataValidator $formDataValidator
    ) {
        parent::__construct($context);
        $this->contactFactory = $contactFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->resultRedirectFactory = $resultRedirectFactory;
        $this->formDataValidator = $formDataValidator;
    }

 public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();
   
        if (!$data) {
            $this->messageManager->addErrorMessage(__('No data received.'));
            return $resultRedirect->setPath('*/*/');
        }
   
         
        try {
            // Validate the form data
            $this->formDataValidator->validate($data);
            $id = $this->getRequest()->getParam('user_id');
            $model = $this->contactFactory->create();
   
            if ($id) {
                $model->load($id);
                if (!$model->getId()) {
                    $this->messageManager->addErrorMessage(__('This record no longer exists.'));
                    return $resultRedirect->setPath('*/*/');
                }
            }
   
            $model->setData($data);
            $model->save();
   
            $this->messageManager->addSuccessMessage(__('Record saved successfully.'));
            return $resultRedirect->setPath('*/*/');
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('An error occurred while saving.'));
            return $resultRedirect->setPath('*/*/add');
        }
   
    }

}
