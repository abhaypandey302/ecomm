<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 100)->nullable()->unique()->after('slug');
            $table->decimal('compare_price', 10, 2)->nullable()->after('price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete()->after('user_id');
            $table->decimal('discount', 10, 2)->default(0)->after('total');
            $table->decimal('subtotal', 10, 2)->default(0)->after('discount');
            $table->string('phone', 20)->nullable()->after('shipping_address');
            $table->string('email')->nullable()->after('phone');
            $table->string('name')->nullable()->after('email');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('comment');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'compare_price']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['coupon_id']);
            $table->dropColumn(['coupon_id', 'discount', 'subtotal', 'phone', 'email', 'name']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
