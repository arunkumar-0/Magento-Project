<?php
namespace EMP2407384\GridForm\Model\FormData;

use Magento\Ui\DataProvider\AbstractDataProvider;
use EMP2407384\GridForm\Model\ResourceModel\Contact\CollectionFactory;


class DataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $loadedData;

    public function __construct(

        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = [],
        
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        
    }

    public function getData()

{
         //for debugging 
        // $items = $this->collection->getItems();
        // echo '<pre>';
        // print_r($items);
        // exit;


if (!$this->loadedData) {
    
        $items = $this->collection->getItems();
        $data = [];
        foreach ($items as $item) {
            $data[] = $item->getData(); // convert each item to an array
        }

        $this->loadedData = [
            'items' => $data,
            'totalRecords' => $this->collection->getSize()
        ];
    }

    return $this->loadedData;
}
}
    
