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
        Schema::create('Stories', function(Blueprint $table){
            $table->id();
            $table->string('story_title');
            $table->string('story_duo');
            $table->string('story_status');
            $table->string('story_platform');
            $table->string('story_url',2048);
            $table->string('story_prevUrl',2048)->nullable(); // <-- ADD ->nullable()    
        $table->string('story_readingProgress');
            $table->text('story_plot');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
