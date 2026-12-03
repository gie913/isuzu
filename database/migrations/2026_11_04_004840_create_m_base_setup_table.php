<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_base_setup')) {
            Schema::create('m_base_setup', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('title')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keyword')->nullable();
                $table->longText('long_description')->nullable();
                $table->tinyInteger('using_dual_lang')->default(0);
                $table->string('default_lang')->default('en');
                $table->string('primary_image_src')->nullable();
                $table->string('secondary_image_src')->nullable();
                $table->string('alternative1_image_src')->nullable();
                $table->string('alternative2_image_src')->nullable();
                $table->string('alternative_image_src')->nullable();
                $table->string('x_icon_src')->nullable();
                $table->string('author')->nullable();
                $table->json('address')->nullable();
                $table->json('contact')->nullable();
                $table->json('dashboard_theme_config')->nullable();
                $table->string('asset_version')->nullable();
                $table->longText('additional_scripts')->nullable();
                $table->boolean('is_active')->default(true);
                $table->uuid('created_by')->nullable();
                $table->uuid('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('m_base_setup');
    }
};