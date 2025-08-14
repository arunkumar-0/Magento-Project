<?php

namespace EMP2407384\GridForm\Model\FormData; 
use Magento\Ui\DataProvider\AbstractDataProvider;

use EMP2407384\GridForm\Model\ResourceModel\Contact\CollectionFactory;

use Magento\Framework\App\RequestInterface;
 
class AddDataProvider extends AbstractDataProvider

{

    protected $loadedData;

    protected $request;
 
    public function __construct(

        $name,

        $primaryFieldName,

        $requestFieldName,

        CollectionFactory $collectionFactory,

        RequestInterface $request,

        array $meta = [],

        array $data = []

    ) {

        $this->collection = $collectionFactory->create();

        $this->request = $request;

        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);

    }
 
    public function getData()

    {

        if (isset($this->loadedData)) {

            return $this->loadedData;

        }
 
        $id = $this->request->getParam('id'); // or 'entity_id' if you use that as primary key

        $items = $this->collection->getItems();
 
        if ($id) {

            foreach ($items as $item) {

                if ($item->getId() == $id) {

                    $this->loadedData[$item->getId()] = $item->getData();

                    break;

                }

            }

        }
 
        return $this->loadedData ?? [];

    }

}

 