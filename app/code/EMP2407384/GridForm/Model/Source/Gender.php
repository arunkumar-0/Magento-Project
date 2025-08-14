<?php

namespace EMP2407384\GridForm\Model\Source;
 
use Magento\Framework\Data\OptionSourceInterface;
 
class Gender implements OptionSourceInterface

{

    public function toOptionArray()

    {

        return [

            ['value' => 'male', 'label' => __('Male')],

            ['value' => 'female', 'label' => __('Female')],

            ['value' => 'other', 'label' => __('Other')],

        ];

    }

}

 