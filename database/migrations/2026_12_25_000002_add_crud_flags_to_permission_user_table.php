<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permission_user', function (Blueprint $table): void {
            $table->boolean('can_read')->default(false);
            $table->boolean('can_edit')->default(false);
            $table->boolean('can_delete')->default(false);
        });

        DB::table('permission_user')->update([
            'can_read' => true,
            'can_edit' => true,
            'can_delete' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('permission_user', function (Blueprint $table): void {
            $table->dropColumn(['can_read', 'can_edit', 'can_delete']);
        });
    }
};
