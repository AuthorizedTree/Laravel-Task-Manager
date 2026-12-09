
<?php

// Provides Laravel's base migration functionality.
use Illuminate\Database\Migrations\Migration;
// Allows us to define database columns and their data types.
use Illuminate\Database\Schema\Blueprint;
// Provides methods for creating, modifying and deleting database tables.
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->string('title', 255);

            $table->text('description')->nullable();

            $table->enum('status', [
                'pending',
                'completed'
            ])->default('pending');

            $table->unsignedInteger('position')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
