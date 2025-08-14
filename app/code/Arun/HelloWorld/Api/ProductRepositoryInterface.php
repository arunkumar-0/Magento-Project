<?php
namespace Arun\HelloWorld\Api;
interface ProductRepositoryInterface
{
    /**
     * Return a filtered product.
     *
     * @param int $id
     * @return \Arun\HelloWorld\Api\ResponseItemInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getItem(int $id);
    /**
     * Set descriptions for the products.
     *
     * @param \Arun\HelloWorld\Api\RequestItemInterface[] $products
     * @return void
     */
    public function setDescription(array $products);
}