<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehilla_nights', function (Blueprint $table) {
            $table->id();
            $table->string('gathering_name');
            $table->string('host_name');
            $table->date('meets_on')->nullable();
            $table->string('topic_name');
            $table->boolean('open_new')->default(false);
            $table->unsignedInteger('seats')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehilla_nights');
    }
};
