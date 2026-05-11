<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'quantity')) {
            DB::statement('ALTER TABLE products MODIFY quantity DECIMAL(15,3) NULL');
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'quantity')) {
            DB::statement('ALTER TABLE order_items MODIFY quantity DECIMAL(15,3) NOT NULL');
        }

        if (Schema::hasTable('product_inventory')) {
            if (Schema::hasColumn('product_inventory', 'initial_stock')) {
                DB::statement('ALTER TABLE product_inventory MODIFY initial_stock DECIMAL(15,3) NULL');
            }

            if (Schema::hasColumn('product_inventory', 'current_stock')) {
                DB::statement('ALTER TABLE product_inventory MODIFY current_stock DECIMAL(15,3) NULL');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'quantity')) {
            DB::statement('ALTER TABLE products MODIFY quantity INT NULL');
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'quantity')) {
            DB::statement('ALTER TABLE order_items MODIFY quantity INT NOT NULL');
        }

        if (Schema::hasTable('product_inventory')) {
            if (Schema::hasColumn('product_inventory', 'initial_stock')) {
                DB::statement('ALTER TABLE product_inventory MODIFY initial_stock INT NULL');
            }

            if (Schema::hasColumn('product_inventory', 'current_stock')) {
                DB::statement('ALTER TABLE product_inventory MODIFY current_stock INT NULL');
            }
        }
    }
};
