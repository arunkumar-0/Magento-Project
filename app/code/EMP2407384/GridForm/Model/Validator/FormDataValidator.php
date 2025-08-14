<?php 
namespace EMP2407384\GridForm\Model\Validator;

// Here I am using validations for the form
use Magento\Framework\Exception\LocalizedException;

class FormDataValidator
{
    
    public function validate(array $data)
    {

        if (empty($data['first_name'])) {
            throw new LocalizedException(__('First Name is required.'));
        }

        if (!preg_match("/^[a-zA-Z-' ]*$/", $data['first_name'])) {
            throw new LocalizedException(__('First Name can only contain letters, apostrophes, hyphens, and spaces.  The value "%1" is not valid.',$data['first_name']));
        }

        if (empty($data['last_name'])) {
            throw new LocalizedException(__('Last Name is required.'));
        }

        if (!preg_match("/^[a-zA-Z-' ]*$/", $data['last_name'])) {
            throw new LocalizedException(__('Last Name can only contain letters, apostrophes, hyphens, and spaces.  The value "%1" is not valid.',$data['last_name']));
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new LocalizedException(__('Valid email is required.'));
        }

        if (empty($data['dob'])) {
           
            throw new LocalizedException(__('Date of Birth is required.'));
        }

         
            $dobDate = new \DateTime($data['dob']);
            $currentDate = new \DateTime('today'); 

            if ($dobDate > $currentDate) {
                throw new LocalizedException(__('Date of Birth cannot be a future date.  The value "%1" is not valid.',$data['dob']));
            }
        

        if (empty($data['gender'])) {
            throw new LocalizedException(__('gender is required.'));
        }

      if (empty($data['telephone']) || !preg_match('/^\d{10}$/', $data['telephone'])) {
    throw new LocalizedException(__('Telephone number is required and must be 10 digits.  The value "%1" is not valid. ' ,$data['telephone']));
        }      
    }
}