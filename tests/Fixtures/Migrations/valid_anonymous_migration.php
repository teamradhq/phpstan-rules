<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * @throws RuntimeException
     */
    public function up(): void
    {
        Schema::create('test_table', static function (Blueprint $blueprint): void {
            $blueprint->id();
            $blueprint->timestamps();
        });
    }

    /**
     * @throws RuntimeException
     */
    public function down(): void
    {
        Schema::dropIfExists('test_table');
    }
};
