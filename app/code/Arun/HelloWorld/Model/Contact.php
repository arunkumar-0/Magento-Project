<?php
namespace Arun\HelloWorld\Model;
 
use Magento\Framework\Model\AbstractModel;
 
class Contact extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Arun\HelloWorld\Model\ResourceModel\Contact::class);
    }
}