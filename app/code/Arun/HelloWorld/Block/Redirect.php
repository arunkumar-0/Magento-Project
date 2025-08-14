<?php
namespace Arun\HelloWorld\Block;

use Magento\Framework\View\Element\Template;
use Magento\Customer\Model\Session;
use Magento\Framework\UrlInterface;

class Redirect extends Template
{
    protected $_isScopePrivate = true;
    protected $customerSession;
    protected $urlBuilder;

    public function __construct(
        Template\Context $context,
        Session $customerSession,
        UrlInterface $urlBuilder,
        array $data = []
    ) {
        $this->customerSession = $customerSession;
        $this->urlBuilder = $urlBuilder;
        parent::__construct($context, $data);
    }

    public function isLoggedIn()
    {
        return $this->customerSession->isLoggedIn();
    }

    public function getRedirectUrl()
    {
        return $this->isLoggedIn()
            ? $this->urlBuilder->getUrl('helloworld/loggedin/index')
            : $this->urlBuilder->getUrl('customer/account/login');
    }
}