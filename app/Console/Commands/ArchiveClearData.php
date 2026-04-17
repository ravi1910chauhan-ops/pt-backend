<?php

namespace App\Console\Commands;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use App\Services\Item\RecalculateItemService;
use DB;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class ArchiveClearData extends Command
{
    protected $name = 'archive:clear-data';

    protected $description = 'Remove all records except items(and inventory) and User(balance), Warehouses etc';

    protected $signature = 'archive:clear-data {--check}';
    private $startTime;

    /**
     */
    public function handle(): void
    {
        ini_set('memory_limit', '-1');
        $this->startTime = microtime(true);

        // check option is needed in order to check balance and inventory after archivation
        $check = $this->option('check');

        if ($check) {
            $this->checkUserBalance();
            $this->checkInventories();
        } else {
            $this->fixUserBalance();
            $this->createUserBalances();
            $this->deleteDataFromTables();
            $this->clearInventories();
        }

        $endTime = microtime(true);
        $executionTime = $endTime - $this->startTime;
        $this->info("Command executed in {$executionTime} seconds");
    }

    private function deleteDataFromTables()
    {
        // NOTE:
        //  'credit_charges'  are deleted separately in dedicated function in this file
        //  because data should also be inserted to these tables
        $tablesToDelete = [
            'inventory_adjustments',
            'files',
            'file_relations',
            'invoice_items',
            'invoice_tracking_numbers',
            'invoices',
            'payments',
            'receipt_items',
            'receipts',
            'return_task_item_serials',
            'return_task_items',
            'return_tasks',
            'rma_tracking_number_items',
            'rma_tracking_numbers',
            'serial_histories',
            'serials',
            'synchronize_tasks',
            'ticket_histories',
            'ticket_type_relations',
            'tickets',
            'tracking_numbers',
            'transaction_rewards'
        ];

        foreach ($tablesToDelete as $table) {
            DB::table($table)->delete();

            $this->info("Data removed from {$table}.");
        }

        $tablesToTruncate = [
            'log_actions',
            'logs',
        ];
        foreach ($tablesToTruncate as $table) {
            DB::table($table)->truncate();
            $this->info("Data truncated from {$table}.");
        }
    }

    public function checkUserBalance()
    {
        $this->info("Started user balance checking");
        User::chunkById(200, function (Collection $users) {
            foreach ($users as $user) {
                $currentBalance = $user->getBalance();
                $storedBalance = $user->balance;

                $currentBalance = round($currentBalance, 2);
                $storedBalance = round($storedBalance, 2);

                if ($currentBalance !== $storedBalance) {
                    echo "Error:" . $user->id . ": $currentBalance : " . $storedBalance . "\n";
                }
            }
        });
    }

    /**
     * Go throght each user and calculate balance again.
     * If it differs from balance stored in the balance field of user table - then update it
     */
    public function fixUserBalance()
    {
        $this->info("Started user balance fixing");
        User::chunkById(200, function (Collection $users) {
            foreach ($users as $user) {
                $currentBalance = $user->getBalance();
                $storedBalance = $user->balance;

                $currentBalance = round($currentBalance, 2);
                $storedBalance = round($storedBalance, 2);

                if ($currentBalance !== $storedBalance) {
                    $user->balance = $currentBalance;
                    $user->save();
                    echo "Fixed:" . $user->id . ": $currentBalance : " . $storedBalance . "\n";
                }
            }
        });
    }

    /**
     * Creates user balances.
     *
     * Go thought each user and if he has a non-zero balance create credit or charge accordingly.
     * Delete all previous creadit charges stored in this table before creating new ones
     */
    private function createUserBalances()
    {
        // Nathan  will be creator for this oepration
        $admin = User::where('uid', '23052')->first();

        $creditChargeData = [];
//        $users = User::where('balance', '<>', 0)->orderBy('id', 'asc')->get();

        User::chunkById(200, function (Collection $users) use (&$creditChargeData, $admin) {
            foreach ($users as $user) {
                $currentBalance = $user->balance;

                $currentBalance = round($currentBalance, 2);

                if ($currentBalance != 0) {
                    $creditChargeData[] = [
                        'type' => ($currentBalance > 0) ? CreditCharge::TYPE_CREDIT : CreditCharge::TYPE_CHARGE,
                        'buyer_id' => $user->id,
                        'amount' => ($currentBalance > 0) ? $currentBalance : ((-1) * $currentBalance),
                        'notes' => 'Balance as of ' . date('m/d/Y'),
                        'created_by' => $admin->id,
                        'created_at' => time(),
                        'updated_at' => time()
                    ];
                }
            }
        });

        $countUserList = count($creditChargeData);
        $this->info("Total users with balance {$countUserList}.");

        // IMPORTANT! delete all credit_charges of the users before we will add balances
        DB::table('credit_charges')->delete();

        // add all current balances as credit charges
        CreditCharge::insert($creditChargeData);

        $endTime = microtime(true);
        $executionTime = $endTime - $this->startTime;
        $this->info("Users processed in {$executionTime} seconds");
    }

    /**
     * Because we will import inventories from csv file we need to clear all invenotry for items
     * as well as set initial calculated cost for them
     * Also we should cleat total inventory in warehouse and
     */
    private function clearInventories()
    {
        $this->info("Started inventory clearing");

        Item::query()->update([
            'total_cost' => 0,
            'can_be_deleted' => 1,
            'inventory' => 0,
        ]);

        $items = Item::orderBy('id', 'asc')->get();
        foreach ($items as $item) {
            $calculatedCost = (floatval($item->cost) + floatval($item->commission));
            DB::table('items')
                ->where('id', $item->id)
                ->update(['calculated_cost' => $calculatedCost]);
        }

        Warehouse::recalcTotal();
        $this->info("Finish inventory clearing");
    }

    public function checkInventories()
    {
        $this->info("Started inventory checking");

        $items = Item::orderBy('id', 'asc')->get();
        foreach ($items as $item) {
            $storedInventory = $item->inventory;
            $currentInventory = (new RecalculateItemService())->inventoryValue($item);

            if ($storedInventory !== $currentInventory) {
                $this->warn("Item  {$item->id}: current  {$currentInventory}: stored {$storedInventory}");
            }
        }
        $this->info("Finish inventory checking");
    }
}
