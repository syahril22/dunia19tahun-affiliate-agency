
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_performances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('affiliate_account_id')
                ->constrained('affiliate_accounts')
                ->cascadeOnDelete();

            $table->string('content_code');
            $table->string('product_name');
            $table->string('hook')->nullable();
            $table->string('video_url')->nullable();

            $table->dateTime('published_at')->nullable();

            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->unsignedBigInteger('orders')->default(0);

            $table->decimal('revenue', 15, 2)->default(0);
            $table->decimal('commission', 15, 2)->default(0);
            $table->decimal('production_cost', 15, 2)->default(0);

            $table->unsignedInteger('production_minutes')->default(0);

            $table->string('status')->default('Dipublikasikan');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['affiliate_account_id', 'content_code'],
                'content_performance_account_code_unique'
            );

            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_performances');
    }
};
