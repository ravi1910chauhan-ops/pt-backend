<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\File\File;

class FileTableSeeder extends Seeder {

    public const FILE_1 = 1;
    public const FILE_2 = 2;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        File::create([
            'id' => self::FILE_1,
            'url' => random_int(100000, 10000000),
            'file_size' => random_int(1000, 10000),
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        File::create([
            'id' => self::FILE_2,
            'url' => random_int(100000, 10000000),
            'file_size' => random_int(1000, 10000),
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }
}
