<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('email');
            $table->string('custom_domain')->nullable()->unique()->after('slug');
        });

        // Población inicial de slugs y dominios para usuarios existentes
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $slug = match ($user->email) {
                'admin@admin.com' => 'admin',
                'mjgaliciab@gmail.com' => 'mario-galicia',
                'itza@admin.com' => 'itza',
                default => Str::slug($user->name) ?: 'user-'.$user->id,
            };

            // Asegurar unicidad si hay colisiones
            $originalSlug = $slug;
            $counter = 1;
            while (DB::table('users')->where('slug', $slug)->where('id', '!=', $user->id)->exists()) {
                $slug = $originalSlug.'-'.$counter;
                $counter++;
            }

            $customDomain = match ($user->email) {
                'mjgaliciab@gmail.com' => 'portfolio.test',
                default => null,
            };

            DB::table('users')->where('id', $user->id)->update([
                'slug' => $slug,
                'custom_domain' => $customDomain,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['custom_domain']);
            $table->dropColumn(['slug', 'custom_domain']);
        });
    }
};
