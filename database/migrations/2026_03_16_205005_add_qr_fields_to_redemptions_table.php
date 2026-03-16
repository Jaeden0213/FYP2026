<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('redemptions', function (Blueprint $table) {
            $table->string('qr_token')->unique()->nullable()->after('status');
            $table->timestamp('expires_at')->nullable()->after('redeemed_at');
            $table->timestamp('used_at')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('redemptions', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'expires_at', 'used_at']);
        });
    }
};
