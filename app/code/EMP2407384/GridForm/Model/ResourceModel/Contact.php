<?php
namespace EMP2407384\GridForm\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Contact extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('form_data', 'user_id'); // Replace with your table name and primary key
    }
}