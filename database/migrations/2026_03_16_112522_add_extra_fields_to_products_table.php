<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->decimal('mrp',10,2)->nullable()->after('price');
            $table->decimal('cost_price',10,2)->nullable()->after('mrp');
            $table->decimal('platform_discount',5,2)->nullable()->after('discount');

            $table->decimal('gst_percentage',5,2)->nullable()->after('platform_discount');
            $table->decimal('shipping_charge',10,2)->nullable()->after('gst_percentage');

            $table->string('size')->nullable()->after('shipping_charge');
            $table->string('color')->nullable()->after('size');

            $table->longText('variants')->nullable()->after('color');

            $table->string('video')->nullable()->after('variants');

            $table->integer('likes')->nullable()->after('video');

        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropColumn([
                'mrp',
                'cost_price',
                'platform_discount',
                'gst_percentage',
                'shipping_charge',
                'size',
                'color',
                'variants',
                'video',
                'likes'
            ]);

        });
    }
};