<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('deal_notes', function (Blueprint $table) {
            $table->boolean('is_selected')->default(false)->after('note_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deal_notes', function (Blueprint $table) {
            $table->dropColumn('is_selected');
        });
    }
};