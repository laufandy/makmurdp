<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->unique()->after('name');
            });
        }

        if (! Schema::hasColumn('users', 'nomor_whatsapp')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nomor_whatsapp')->nullable()->unique()->after('divisi');
            });
        }

        foreach (DB::table('users')->get() as $user) {
            $updates = [];

            if (empty($user->username)) {
                $updates['username'] = $user->name;
            }

            if (empty($user->nomor_whatsapp)) {
                $updates['nomor_whatsapp'] = '62'.str_pad((string) $user->id, 10, '0', STR_PAD_LEFT);
            }

            if ($updates !== []) {
                DB::table('users')->where('id', $user->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }

            if (Schema::hasColumn('users', 'nomor_whatsapp')) {
                $table->dropColumn('nomor_whatsapp');
            }
        });
    }
};
