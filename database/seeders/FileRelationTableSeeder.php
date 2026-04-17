<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\File\FileRelation;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\FileTableSeeder;

class FileRelationTableSeeder extends Seeder {

    public const FILE_RELATION_1 = 1;
    public const FILE_RELATION_2 = 2;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        FileRelation::create([
            'id' => self::FILE_RELATION_1,
            'model' => FileRelation::MODEL_TICKET,
            'model_id' => TicketTableSeeder::TICKET_1,
            'file_id' => FileTableSeeder::FILE_1,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        FileRelation::create([
            'id' => self::FILE_RELATION_2,
            'model' => FileRelation::MODEL_TICKET,
            'model_id' => TicketTableSeeder::TICKET_2,
            'file_id' => FileTableSeeder::FILE_2,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }
}
