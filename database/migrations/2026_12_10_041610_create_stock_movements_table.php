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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->comment('対象の商品')->constrained('items')->restrictOnDelete();
            $table->foreignId('user_id')->comment('登録した担当者')->constrained('users')->restrictOnDelete();
            $table->string('type', 10)->comment('区分（in＝入庫、out＝出庫）');
            $table->integer('quantity')->unsigned()->comment('数量');
            $table->string('note', 255)->nullable()->comment('メモ');
            $table->timestamps();
            });
            }
            
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
