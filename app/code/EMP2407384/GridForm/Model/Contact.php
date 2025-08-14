<?php
namespace EMP2407384\GridForm\Model;

use Magento\Framework\Model\AbstractModel;

class Contact extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\EMP2407384\GridForm\Model\ResourceModel\Contact::class);
    }
}