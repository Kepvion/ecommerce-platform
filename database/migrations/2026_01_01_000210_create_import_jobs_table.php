<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('import_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // scraper, woocommerce, shopify, csv, xml
            $table->string('source_url')->nullable();
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->integer('total_items')->default(0);
            $table->integer('imported_items')->default(0);
            $table->json('error_log')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('import_jobs');
    }
};