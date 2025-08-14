<?php
namespace EMP2407384\GridForm\Controller\Index;

use Magento\Framework\App\Action\Action; 
use Magento\Framework\App\Action\Context;
use EMP2407384\GridForm\Model\ContactFactory; // Import the ContactFactory
use Magento\Framework\Controller\Result\RedirectFactory;
use EMP2407384\GridForm\Model\Validator\FormDataValidator;

//For sending email
use Magento\Framework\Mail\Template\TransportBuilder;

// access to store-specific context—like store ID, code, name, website, and locale
//I can remove store manager but then I'll hardcode the store ID in the email template
use Magento\Store\Model\StoreManagerInterface;

class Post extends Action
{
    protected $contactFactory;
    protected $resultRedirectFactory;
    protected $formDataValidator; 
    protected $transportBuilder;
    protected $storeManager;

    public function __construct(
        Context $context,
        ContactFactory $contactFactory, // Inject the ContactFactory
        RedirectFactory $resultRedirectFactory,
        FormDataValidator $formDataValidator, 
        // For sending email
        TransportBuilder $transportBuilder,
        StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
        $this->contactFactory = $contactFactory;
        $this->resultRedirectFactory = $resultRedirectFactory;
        $this->formDataValidator = $formDataValidator; 
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
    }

    public function execute()
    {
        $postData = $this->getRequest()->getPostValue();

        // Check if post data is not empty
        if (!empty($postData)) {
            try {
                $this->formDataValidator->validate($postData); 
                // Create a new Contact model instance
                $contact = $this->contactFactory->create();

                // Set the data from the form
                $contact->setData([
                    'first_name' => $postData['first_name'] ?? null,
                    'last_name' => $postData['last_name'] ?? null,
                    'email' => $postData['email'] ?? null,
                    'dob' => $postData['dob'] ?? null,
                    'gender' => $postData['gender'] ?? null,
                    'telephone' => $postData['telephone'] ?? null,
                ]);

                // Save the data to the database
                $contact->save();

                    // Prepare email data
                    $storeId = $this->storeManager->getStore()->getId();
                    $transport= $this->transportBuilder
                ->setTemplateIdentifier('contact_email') // email template identifier should match in your module's email templates id
                ->setTemplateOptions([
                    'area' => 'frontend',
                    'store' => $storeId,
                ])
                ->setTemplateVars([
                    'first_name' => $postData['first_name'] ?? '',
                    'last_name' => $postData['last_name'] ?? '',
                    'email' => $postData['email'] ?? '',
                    'dob' => $postData['dob'] ?? '',
                    'gender' => $postData['gender'] ?? '',
                    'telephone' => $postData['telephone'] ?? '',
                    ])->setFrom(['email'=>"Owner@gmail.com" , 'name' => 'Owner'
                    ]) ->addTo($postData['email'])->getTransport();

                    $transport->sendMessage();

                // Add a success message
                $this->messageManager->addSuccessMessage(__('Form submitted successfully!'));
            } 
            catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $this->resultRedirectFactory->create()->setPath('gridform/index/index');
             // STOP further execution
           return $this->resultRedirectFactory->create()->setPath('gridform/index/index');
       }catch (\Exception $e) {
                // Add an error message if something goes wrong
                $this->messageManager->addErrorMessage(__('An error occurred while saving the data: ') . $e->getMessage());
            }
        } else {
            $this->messageManager->addErrorMessage(__('No data received.'));
        }

        // Redirect back to the form or another page
        return $this->resultRedirectFactory->create()->setPath('gridform/index/index');     
    }
}