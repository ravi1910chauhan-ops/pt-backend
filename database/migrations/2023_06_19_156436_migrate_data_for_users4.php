<?php

use Illuminate\Database\Migrations\Migration;

class MigrateDataForUsers4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        $query = User::query();
//        $i=0;
//        foreach ($query->lazy(100) as $user) {
//            $user->new_email_request_exists = $user->newEmailRequestExists() !== null;
//            $user->can_be_deleted = $user->canBeDeleted();
////            $user->balance = $user->getBalance();
//            $user->unsetEventDispatcher();
//            $user->update([
//                'new_email_request_exists' => $user->new_email_request_exists,
//                'can_be_deleted' => $user->can_be_deleted,
//                'balance' => $user->balance,
//            ]);
//
//            if ($i == 0) {
//                flush();
//            }
//            $i++;
//        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
