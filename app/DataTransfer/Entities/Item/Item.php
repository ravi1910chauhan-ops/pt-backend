<?php

namespace App\DataTransfer\Entities\Item;

use App\DataTransfer\Contracts\DataInterface;
use App\DataTransfer\DataAdapter;

/**
 * Class Order
 *
 * @package App\Services\TagApp\DataTransfer\Entities
 */
class Item extends DataAdapter implements DataInterface
{
    protected string $filePath = 'app/DataTransfer/Entities/Item/items.csv';

    protected string $table = 'items';

    /**
     * @var array
     */
    private array $template = [
        'title' => 'TITLE',
        'cost' => 'COST',
        'upc' => 'UPC',
        'image_link' => 'IMAGE',
    ];

    /**
     * @return array
     */
    public function getTemplate(): array
    {
        return $this->template;
    }
}
