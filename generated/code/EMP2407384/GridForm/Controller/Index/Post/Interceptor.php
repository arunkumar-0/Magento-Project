<?php
namespace EMP2407384\GridForm\Controller\Index\Post;

/**
 * Interceptor class for @see \EMP2407384\GridForm\Controller\Index\Post
 */
class Interceptor extends \EMP2407384\GridForm\Controller\Index\Post implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\Action\Context $context, \EMP2407384\GridForm\Model\ContactFactory $contactFactory, \Magento\Framework\Controller\Result\RedirectFactory $resultRedirectFactory, \EMP2407384\GridForm\Model\Validator\FormDataValidator $formDataValidator, \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder, \Magento\Store\Model\StoreManagerInterface $storeManager)
    {
        $this->___init();
        parent::__construct($context, $contactFactory, $resultRedirectFactory, $formDataValidator, $transportBuilder, $storeManager);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
