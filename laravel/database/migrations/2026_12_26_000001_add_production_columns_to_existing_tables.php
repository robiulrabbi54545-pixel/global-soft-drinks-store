<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users: account status + Fortify compatibility columns
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role')->index();
            }
            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('password');
            }
            if (! Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            }
            if (! Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            }
        });

        // Categories: image & active status
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'image_path')) {
                $table->string('image_path')->nullable()->after('description');
            }
            if (! Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('sort_order')->index();
            }
        });

        // Products: SKU, sale_price, sales_count
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 64)->nullable()->unique()->after('slug');
            }
            if (! Schema::hasColumn('products', 'sale_price')) {
                $table->decimal('sale_price', 10, 2)->nullable()->after('price');
            }
            if (! Schema::hasColumn('products', 'sales_count')) {
                $table->unsignedInteger('sales_count')->default(0)->after('stock_quantity')->index();
            }
        });

        // Orders: state, discount, tax, coupon, idempotency, cancellation metadata
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'state')) {
                $table->string('state', 120)->nullable()->after('city');
            }
            if (! Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('subtotal');
            }
            if (! Schema::hasColumn('orders', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('delivery_fee');
            }
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code', 40)->nullable()->after('tax_amount')->index();
            }
            if (! Schema::hasColumn('orders', 'idempotency_key')) {
                $table->string('idempotency_key', 100)->nullable()->unique()->after('order_number');
            }
            if (! Schema::hasColumn('orders', 'currency_code')) {
                $table->string('currency_code', 8)->default('INR')->after('total');
            }
            if (! Schema::hasColumn('orders', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('orders', 'cancellation_reason')) {
                $table->string('cancellation_reason', 255)->nullable()->after('cancelled_at');
            }
        });

        // Widen orders.payment_method / payment_status on MySQL so razorpay + failed are valid values
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY payment_method ENUM('cod','razorpay') NOT NULL DEFAULT 'cod'");
            DB::statement("ALTER TABLE orders MODIFY payment_status ENUM('unpaid','pending','paid','failed','refunded') NOT NULL DEFAULT 'unpaid'");
        }

        // Order Items: snapshot SKU
        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'product_sku')) {
                $table->string('product_sku', 64)->nullable()->after('product_slug');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'product_sku')) {
                $table->dropColumn('product_sku');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter([
                'state',
                'discount_amount',
                'tax_amount',
                'coupon_code',
                'idempotency_key',
                'currency_code',
                'cancelled_at',
                'cancellation_reason',
            ], fn ($c) => Schema::hasColumn('orders', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter(['sku', 'sale_price', 'sales_count'], fn ($c) => Schema::hasColumn('products', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            $cols = array_filter(['image_path', 'is_active'], fn ($c) => Schema::hasColumn('categories', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter([
                'is_active',
                'two_factor_secret',
                'two_factor_recovery_codes',
                'two_factor_confirmed_at',
            ], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
