<?php
namespace EMP2407384\GridForm\Model\ResourceModel\Contact;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \EMP2407384\GridForm\Model\Contact::class,
            \EMP2407384\GridForm\Model\ResourceModel\Contact::class
        );
    }
}