<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up()
    {
        Schema::table('prestasis', function (Blueprint $table) {
            $table->string('prestasi_seo')->nullable()->unique()->after('judul');
        });

        // Isi slug untuk data lama. Akhiran id menjamin slug tidak kembar.
        foreach (DB::table('prestasis')->orderBy('id')->get() as $row) {
            $slug = Str::slug($row->judul) ?: 'prestasi';

            DB::table('prestasis')
                ->where('id', $row->id)
                ->update(['prestasi_seo' => $slug . '-' . $row->id]);
        }
    }

    public function down()
    {
        Schema::table('prestasis', function (Blueprint $table) {
            $table->dropUnique(['prestasi_seo']);
            $table->dropColumn('prestasi_seo');
        });
    }
};