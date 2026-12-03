<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_product')) {
            Schema::create('m_product', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('slug', 300)->nullable()->index();
                $table->text('meta_description')->nullable();
                $table->string('name', 255)->nullable()->index();
                $table->string('product_type', 36)->default('-')->index();
                $table->string('product_category', 36)->default('-')->index();
                $table->string('wheel_configuration_id', 36)->nullable()->index();
                $table->string('load_capacity_id', 36)->nullable()->index();
                $table->string('wheelbase_id', 36)->nullable()->index();
                $table->string('horse_power_id', 36)->nullable()->index();
                $table->string('seating_capacity_id', 36)->nullable()->index();
                $table->year('production_year')->nullable();
                $table->double('price')->nullable()->index();
                $table->text('description')->nullable();
                $table->text('image1_src')->nullable();
                $table->text('image2_src')->nullable();
                $table->text('image3_src')->nullable();
                $table->text('image4_src')->nullable();
                $table->text('image5_src')->nullable();
                $table->text('file')->nullable();
                $table->string('tag', 30)->nullable();
                $table->tinyInteger('is_published')->default(0);
                $table->dateTime('published_at')->nullable()->index();
                $table->string('published_by', 36)->nullable()->index();
                $table->string('published_by_name', 200)->nullable();
                $table->tinyInteger('show_as_banner')->default(0);
                $table->double('total_views')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->uuid('created_by')->nullable()->index();
                $table->uuid('updated_by')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('m_product');
    }
};