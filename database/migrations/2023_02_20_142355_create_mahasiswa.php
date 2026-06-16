<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
                $table->id('id_mahasiswa');
                $table->unsignedBigInteger('id_users');
                $table->string('nama_mahasiswa');
                $table->integer('npm');
                $table->string('tempat_lahir');
                $table->date('tgl_lahir');
                $table->enum('jenis_kelamin',['L','P']);
                $table->string('no_hp');
                $table->text('alamat');
                $table->string('semester');
                $table->timestamps();
    
                $table->foreign('id_users')->references('id_users')->on('users');
            });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mahasiswa');
    }
};