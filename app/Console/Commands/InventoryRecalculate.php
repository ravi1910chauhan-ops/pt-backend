<?php
namespace App\Console\Commands;

use App\Models\Item\Item;
use App\Services\Item\RecalculateItemService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InventoryRecalculate extends Command
{
    protected $name = 'inventory:recalculate';

    protected $description = 'Recalculate item inventory.
    This command was suggested by project manager. It is just for self-checking and can be removed in a while';

    protected $signature = 'inventory:recalculate';

    /**
     * @return int
     */
    public function handle(): int
    {
        $data = [];
        $count = 0;
        $items = Item::query()->get();
        foreach ($items as $item) {
            $inventory = (new RecalculateItemService())->inventoryValue($item);
            $totalCost = (new RecalculateItemService())->getTotalCost($item);
            if ($inventory != $item->inventory || $totalCost != $item->total_cost) {
                $count++;
            }
            if ($inventory != $item->inventory) {
                $content = 'Id: '.$item->id.' Inventory: '.$item->inventory.' ==> '.$inventory.PHP_EOL;
                $data[] = $content;
                echo $content;
                $item->inventory = (new RecalculateItemService())->inventoryValue($item);
            }
            if ($totalCost != $item->total_cost) {
                $content = 'Id: '.$item->id.' Total Cost: '.$item->total_cost.' ==> '.$totalCost.PHP_EOL;
                $data[] = $content;
                echo $content;
                $item->total_cost = (new RecalculateItemService())->getTotalCost($item);
            }
            $item->unsetEventDispatcher();
            $item->save();
        }
        echo 'Total Changed ==> '.$count.PHP_EOL;

        if (!empty($data)) {
            DB::table('logs')->insert(['object' => 'inventory:recalculate','log' => json_encode($data)]);
        }

        return self::SUCCESS;
    }
}
