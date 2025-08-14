<?php
namespace Arun\HelloWorld\Model\ResourceModel\Contact;
 
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
 
class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Arun\HelloWorld\Model\Contact::class,
            \Arun\HelloWorld\Model\ResourceModel\Contact::class
        );
    }
}