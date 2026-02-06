<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('suscripcions', function (Blueprint $table) {
            $table->id();
            $table->string("Plan");
            $table->decimal("CostoMensual");
            $table->integer("MaximoDias");
            $table->date("Vencimiento");
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('suscripcions');
    }
};
