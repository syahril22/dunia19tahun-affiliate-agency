
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position')->default('Affiliate Content Creator');
            $table->string('email')->nullable()->unique();
            $table->string('phone', 30)->nullable();
            $table->date('joined_at')->nullable();
            $table->string('photo')->nullable();
            $table->string('status')->default('Aktif');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
