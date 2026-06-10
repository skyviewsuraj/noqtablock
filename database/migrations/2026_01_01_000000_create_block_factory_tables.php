<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Branches
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('cr_number')->nullable();
            $table->string('vat_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Add branch_id to users (assuming users table exists)
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
        });

        // Customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('mobile')->unique();
            $table->string('vat_number')->nullable();
            $table->string('id_number')->nullable(); // CR or National ID
            $table->string('city')->nullable();
            $table->string('area')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->unique();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('unit')->default('PCS');
            $table->decimal('price', 10, 2);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        // Drivers
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('mobile');
            $table->string('vehicle_number');
            $table->string('vehicle_type');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        // Inventories
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('available_stock')->default(0);
            $table->timestamps();
            $table->unique(['branch_id', 'product_id']);
        });

        // Loading Orders
        Schema::create('loading_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('driver_id')->constrained('drivers');
            $table->foreignId('sales_rep_id')->constrained('users');
            $table->string('credit_note_number')->unique();
            $table->enum('status', ['Pending', 'Loaded', 'In Transit', 'Delivered', 'Cancelled'])->default('Pending');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('vat_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // Loading Order Items
        Schema::create('loading_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loading_order_id')->constrained('loading_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });

        // Credit Notes
        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loading_order_id')->constrained('loading_orders')->cascadeOnDelete();
            $table->string('credit_note_number')->unique(); // Links visually to the loading order number
            $table->string('qr_code_data')->nullable(); // ZATCA TLV string
            $table->text('authorized_signature')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // e.g., 'created_order', 'updated_inventory'
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
        });

        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('credit_notes');
        Schema::dropIfExists('loading_order_items');
        Schema::dropIfExists('loading_orders');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('branches');
    }
};
