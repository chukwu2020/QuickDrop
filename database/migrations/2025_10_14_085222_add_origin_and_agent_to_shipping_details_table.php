<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('shipping_details', function (Blueprint $table) {
        $table->string('origin')->nullable();
        $table->string('agent_name')->nullable();
        $table->string('agent_whatsapp')->nullable();
    });
}

public function down()
{
    Schema::table('shipping_details', function (Blueprint $table) {
        $table->dropColumn(['origin', 'agent_name', 'agent_whatsapp']);
    });
}

};
