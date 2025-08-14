<?php
 
namespace EMP2407384\GridForm\Ui\Component\Listing\Column;
 
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\UrlInterface;
//  It extends Magento’s base Column class and overrides the prepareDataSource()
//  method to inject action links into each row of the grid.
class Actions extends Column
{
    const URL_PATH_EDIT = 'formmodule/grid/edit';
 
    protected $urlBuilder;
 
    public function __construct(
        UrlInterface $urlBuilder,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        $this->urlBuilder = $urlBuilder;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }
 
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['user_id'])) {
                    $item[$this->getData('name')]['edit'] = [
                        'href' => $this->urlBuilder->getUrl(self::URL_PATH_EDIT, ['id' => $item['user_id']]),
                        'label' => __('Edit'),
                        'hidden' => false,
                    ];
                }
            }
        }
 
        return $dataSource;
    }
}
 