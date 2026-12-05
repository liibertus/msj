<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $phone = DB::table('site_settings')->where('key', 'contact_phone_display')->value('value');
        if (is_string($phone) && preg_match('/^0[0-9\s().-]+$/', trim($phone))) {
            $digits = preg_replace('/\D+/', '', $phone);
            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            }
            $formatted = $digits === '6282315509025' ? '+62 823-1550-9025' : '+'.$digits;
            DB::table('site_settings')->where('key', 'contact_phone_display')->update(['value' => $formatted]);
        }

        $adminId = DB::table('users')->where('email', 'mentawaisurfjourney@gmail.com')->value('id');
        if ($adminId) {
            DB::table('journal_posts')->whereNull('user_id')->update(['user_id' => $adminId]);
        }
    }

    public function down(): void
    {
        // Data normalization is intentionally not reversed to avoid reintroducing
        // a local-format phone number or removing authors from published articles.
    }
};
