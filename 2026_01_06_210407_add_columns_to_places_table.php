<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('places', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('kategori');
        $table->text('deskripsi')->nullable();
        $table->double('latitude');
        $table->double('longitude');
        $table->string('foto')->nullable();
        $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'kategori',
                'deskripsi',
                'latitude',
                'longitude',
                'foto',
            ]);
        });
    }
};
