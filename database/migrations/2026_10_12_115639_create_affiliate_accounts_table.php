
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('username');
            $table->string('platform');
            $table->string('niche');
            $table->string('target_audience');
            $table->string('responsible_person');
            $table->unsignedInteger('monthly_target')->default(0);
            $table->string('status')->default('Aktif');
            $table->string('profile_image');
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_accounts');
    }
};
