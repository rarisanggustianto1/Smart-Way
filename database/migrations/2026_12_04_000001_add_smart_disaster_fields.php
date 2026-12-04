<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('titik_banjirs')) {
            Schema::table('titik_banjirs', function (Blueprint $table) {
                if (!Schema::hasColumn('titik_banjirs', 'kode_tiket')) {
                    $table->string('kode_tiket', 30)->nullable()->unique();
                }
                if (!Schema::hasColumn('titik_banjirs', 'jumlah_konfirmasi')) {
                    $table->integer('jumlah_konfirmasi')->default(1);
                }
                if (!Schema::hasColumn('titik_banjirs', 'catatan_tindak_lanjut')) {
                    $table->text('catatan_tindak_lanjut')->nullable();
                }
            });
        }

        if (Schema::hasTable('posko_tes')) {
            Schema::table('posko_tes', function (Blueprint $table) {
                if (!Schema::hasColumn('posko_tes', 'status_logistik')) {
                    $table->text('status_logistik')->nullable();
                }
                if (!Schema::hasColumn('posko_tes', 'kebutuhan_mendesak')) {
                    $table->string('kebutuhan_mendesak')->nullable();
                }
                if (!Schema::hasColumn('posko_tes', 'ramah_disabilitas')) {
                    $table->boolean('ramah_disabilitas')->default(true);
                }
                if (!Schema::hasColumn('posko_tes', 'ada_tenaga_medis')) {
                    $table->boolean('ada_tenaga_medis')->default(true);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('titik_banjirs')) {
            Schema::table('titik_banjirs', function (Blueprint $table) {
                $columns = array_values(array_filter([
                    Schema::hasColumn('titik_banjirs', 'kode_tiket') ? 'kode_tiket' : null,
                    Schema::hasColumn('titik_banjirs', 'jumlah_konfirmasi') ? 'jumlah_konfirmasi' : null,
                    Schema::hasColumn('titik_banjirs', 'catatan_tindak_lanjut') ? 'catatan_tindak_lanjut' : null,
                ]));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('posko_tes')) {
            Schema::table('posko_tes', function (Blueprint $table) {
                $columns = array_values(array_filter([
                    Schema::hasColumn('posko_tes', 'status_logistik') ? 'status_logistik' : null,
                    Schema::hasColumn('posko_tes', 'kebutuhan_mendesak') ? 'kebutuhan_mendesak' : null,
                    Schema::hasColumn('posko_tes', 'ramah_disabilitas') ? 'ramah_disabilitas' : null,
                    Schema::hasColumn('posko_tes', 'ada_tenaga_medis') ? 'ada_tenaga_medis' : null,
                ]));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
