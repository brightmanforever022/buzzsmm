<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
{
    if (Schema::connection('mysql')->hasTable('settings') && Schema::connection('mysql')->hasTable('clients')) {
        // Get admin email from clients table
        $adminEmail = DB::table('clients')
            ->where('type', 'admin')
            ->value('email');

        DB::table('settings')->update([
            'smtp_user'           => 'noreply@my-mail-smm.com',
            'smtp_pass'           => 'PHtE6r0OFuntimMuoBMF4/+5HsSgN94v/OI2fVMTs4lCWPQCHU1W/4x5k2O1+R4pA/ETEqWcwIg7uLqYtLmMc268MWYeDWqyqK3sx/VYSPOZsbq6x00ft10ZdE3VXYXpct5s1yLWuNrZNA==',
            'smtp_server'         => 'smtp.zeptomail.in',
            'smtp_port'           => 587,
            'smtp_protocol'       => 'tls',
            'resetpass_email'     => 2,
            'recaptcha'           => 1,
            'ticket_system'       => 1,
            'service_speed'       => 1,
            'alert_type'          => 2,
            'childpanels_page'    => 0,
            'affiliates_page'     => 0,
            'register_page_terms' => 0,
            'admin_mail'          => $adminEmail,
        ]);
    }
}

    public function down()
    {
        // Optional: revert to previous values if needed
    }
};
