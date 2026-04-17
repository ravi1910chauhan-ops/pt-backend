<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Backup\BackupTask;

class CreateBackupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        try {
            Schema::create('backup_tasks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('task_type');
                $table->string('db_file_name')->nullable();
                $table->double('db_file_size', 30, 8)->nullable();
                $table->integer('db_migrations')->nullable();
                $table->tinyInteger('status')->default(BackupTask::STATUS_NEW);
                $table->unsignedInteger('created_at')->nullable();
                $table->unsignedInteger('updated_at')->nullable();
            });
        } catch (\Exception $ex) {

        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        try {
            Schema::connection('meintanance')->dropIfExists('backup_tasks');
        } catch (Exception $ex) {

        }
    }
}
