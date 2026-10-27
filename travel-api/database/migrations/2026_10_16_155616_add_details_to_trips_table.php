
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->text('program')->nullable();
            $table->text('included_services')->nullable();
            $table->text('excluded_services')->nullable();
            $table->string('accommodation')->nullable();
            $table->string('transport')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'program',
                'included_services',
                'excluded_services',
                'accommodation',
                'transport',
            ]);
        });
    }
};
