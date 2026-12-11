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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code',20)->unique()->comment('商品コード（例：ITM-0001）');
            $table->string('name',100)->comment('商品名');
            $table->foreignId('category_id')->comment('カテゴリ')->constrained('categories')->restrictOnDelete();
            $table->foreignId('supplier_id')->comment('仕入先')->constrained('suppliers')->restrictOnDelete();
            $table->integer('price')->unsigned()->comment('単価（円）');
            $table->integer('stock')->unsigned()->default(0)->comment('在庫数');
            $table->integer('reorder_point')->unsigned()->default(10)->comment('発注点');
            $table->text('description')->nullable()->comment('説明');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
