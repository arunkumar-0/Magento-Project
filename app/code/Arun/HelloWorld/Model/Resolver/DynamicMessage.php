<?php
namespace Arun\HelloWorld\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class DynamicMessage implements ResolverInterface
{
    protected $scopeConfig;

    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        // Check if the user is logged in
        $isLoggedIn = $context->getUserId() !== null;

        // Fetch the appropriate message from configuration
        if ($isLoggedIn) {
            $message = $this->scopeConfig->getValue(
                'graphql/custom/loggedin_message',
                ScopeInterface::SCOPE_STORE
            );
        } else {
            $message = $this->scopeConfig->getValue(
                'graphql/custom/guest_message',
                ScopeInterface::SCOPE_STORE
            );
        }

        return [
            'message' => $message ?: 'Default message here'
        ];
    }
}