<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('card_packs')->where('type', 'cigany')->update(['is_default' => false]);
        DB::table('card_packs')->where('slug', 'cigany-kartya')->update([
            'type' => 'cigany',
            'is_default' => true,
        ]);
        DB::table('game_rules')->where('pack_slug', 'cigany-kartya')->update(['pack_type' => 'cigany']);
        DB::table('meaning_groups')->where('slug', 'ciganykartya')->update(['type' => 'cigany']);
    }

    public function down(): void
    {
        DB::table('card_packs')->where('slug', 'cigany-kartya')->update([
            'type' => 'tarot',
            'is_default' => false,
        ]);
        DB::table('game_rules')->where('pack_slug', 'cigany-kartya')->update(['pack_type' => 'tarot']);
        DB::table('meaning_groups')->where('slug', 'ciganykartya')->update(['type' => 'tarot']);
    }
};
