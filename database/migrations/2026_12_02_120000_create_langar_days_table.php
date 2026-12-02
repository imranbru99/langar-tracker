<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('langar_days', function (Blueprint $table) {
            $table->id();
            $table->string('service_label');
            $table->date('served_on')->nullable();
            $table->string('menu_name');
            $table->unsignedInteger('plates')->default(0);
            $table->string('seva_lead');
            $table->boolean('ran_short')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('langar_days');
    }
};
