<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * WordPress-shaped tables: Elementor reads and queries them by their WordPress column names.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('el_posts', function (Blueprint $table) {
            $table->bigIncrements('ID');
            $table->unsignedBigInteger('post_author')->default(0);
            foreach (['post_date', 'post_date_gmt', 'post_modified', 'post_modified_gmt'] as $column) {
                $table->dateTime($column)->nullable();
            }
            foreach (['post_content', 'post_title', 'post_excerpt', 'to_ping', 'pinged', 'post_content_filtered'] as $column) {
                $table->longText($column)->nullable();
            }
            $table->string('post_status', 20)->default('draft');
            $table->string('comment_status', 20)->default('closed');
            $table->string('ping_status', 20)->default('closed');
            $table->string('post_password')->default('');
            $table->string('post_name', 200)->default('')->index();
            $table->unsignedBigInteger('post_parent')->default(0)->index();
            $table->string('guid')->default('');
            $table->integer('menu_order')->default(0);
            $table->string('post_type', 20)->default('post');
            $table->string('post_mime_type', 100)->default('');
            $table->bigInteger('comment_count')->default(0);
            $table->index(['post_type', 'post_status']);
        });

        Schema::create('el_postmeta', function (Blueprint $table) {
            $table->bigIncrements('meta_id');
            $table->unsignedBigInteger('post_id')->index();
            $table->string('meta_key')->index();
            $table->longText('meta_value')->nullable();
        });

        Schema::create('el_options', function (Blueprint $table) {
            $table->bigIncrements('option_id');
            $table->string('option_name', 191)->unique();
            $table->longText('option_value')->nullable();
            $table->string('autoload', 20)->default('yes');
        });

        Schema::create('el_usermeta', function (Blueprint $table) {
            $table->bigIncrements('umeta_id');
            $table->unsignedBigInteger('user_id')->index();
            $table->string('meta_key')->index();
            $table->longText('meta_value')->nullable();
        });

        // Which Eloquent model a builder document belongs to.
        Schema::create('el_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id')->unique();
            $table->string('documentable_type');
            $table->string('documentable_id', 64);
            $table->unique(['documentable_type', 'documentable_id']);
        });
    }

    public function down(): void
    {
        foreach (['el_documents', 'el_usermeta', 'el_options', 'el_postmeta', 'el_posts'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
