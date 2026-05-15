<?php

declare(strict_types=1);

use App\Enums\PaymentGateway;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'pix_code')) {
                $table->text('pix_code')->nullable()->after('checkout_url');
            }

            if (! Schema::hasColumn('payments', 'pix_qr_code_base64')) {
                $table->text('pix_qr_code_base64')->nullable()->after('pix_code');
            }
        });

        DB::table('payments')
            ->whereIn('gateway', ['mercado_pago', 'asaas', 'stripe'])
            ->update(['gateway' => PaymentGateway::AbacatePay->value]);
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            if (Schema::hasColumn('payments', 'pix_qr_code_base64')) {
                $table->dropColumn('pix_qr_code_base64');
            }

            if (Schema::hasColumn('payments', 'pix_code')) {
                $table->dropColumn('pix_code');
            }
        });
    }
};
