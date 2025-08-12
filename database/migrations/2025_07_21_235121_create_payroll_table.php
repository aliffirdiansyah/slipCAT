<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->date('periode');
            $table->string('kodePayroll');
            $table->string('idKaryawan');
            $table->float('kmAktual');
            $table->float('rit');
            $table->float('jmlSpbu');
            $table->float('kl');
            $table->float('upahTetap');
            $table->float('tunjanganJabatan');
            $table->float('lembur');
            $table->float('tunjanganPulsa');
            $table->float('performasi');
            $table->float('insentif3');
            $table->float('insentif');
            $table->float('pba');
            $table->float('tunjanganVariable');
            $table->float('ritase');
            $table->float('tunjangan');
            $table->float('tunjanganMakan');
            $table->float('tunjanganDaerah');
            $table->float('potAdmin');
            $table->float('potHariKerja');
            $table->float('potKeterlambatan');
            $table->float('potPinjaman');
            $table->float('potPph21');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
