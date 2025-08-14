<?php
 
namespace Arun\HelloWorld\Model\PaymentMethod;

 
/**
 * Pay In Store payment method model
 */
class PaymentMethod extends \Magento\Payment\Model\Method\AbstractMethod
{
    /**
     * Payment code4
     *
     * @var string
     */
    protected $_code = 'custompayment';
}