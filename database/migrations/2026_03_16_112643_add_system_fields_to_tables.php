<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        // USERS TABLE
        Schema::table('users', function (Blueprint $table) {

            $table->string('phone')->nullable()->after('email');
            $table->string('country')->nullable()->after('phone');
            $table->string('state')->nullable()->after('country');
            $table->string('district')->nullable()->after('state');
            $table->string('city')->nullable()->after('district');
            $table->string('pincode')->nullable()->after('city');
            $table->text('address')->nullable()->after('pincode');

        });

        // VENDORS TABLE
        Schema::table('vendors', function (Blueprint $table) {

            $table->string('district')->nullable()->after('state');
            $table->string('pincode')->nullable()->after('district');
            $table->text('address')->nullable()->after('pincode');

            $table->decimal('gst_percentage',5,2)->nullable()->after('gst_number');

            $table->integer('shipping_days')->nullable()->after('gst_percentage');
            $table->integer('delivery_days')->nullable()->after('shipping_days');

            $table->string('banner')->nullable()->after('delivery_days');

        });

        // REVIEWS TABLE
        Schema::table('reviews', function (Blueprint $table) {

            $table->unsignedBigInteger('user_id')->nullable()->after('product_id');
            $table->string('image')->nullable()->after('review');

        });

        // ORDERS TABLE
        Schema::table('orders', function (Blueprint $table) {

            $table->decimal('gst_amount',10,2)->nullable()->after('total');
            $table->string('currency')->nullable()->after('gst_amount');
            $table->string('country')->nullable()->after('currency');

        });

    }

    public function down(): void
    {

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone','country','state','district','city','pincode','address'
            ]);
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'district','pincode','address','gst_percentage','shipping_days','delivery_days','banner'
            ]);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn([
                'user_id','image'
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'gst_amount','currency','country'
            ]);
        });

    }
};