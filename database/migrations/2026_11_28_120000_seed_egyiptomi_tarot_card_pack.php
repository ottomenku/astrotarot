<?php

use App\Models\CardPack;
use App\Services\PackCardImporter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $slug = 'egyiptomi-tarot';
        $sort = (int) DB::table('card_packs')->max('sort_order') + 10;

        $backId = DB::table('card_packs')->where('slug', $slug.'-back')->value('id');
        $backFile = 'card-pack/'.$slug.'/card-back/card-back.png';
        if (! $backId && is_file(public_path($backFile))) {
            $backId = DB::table('card_packs')->insertGetId([
                'slug' => $slug.'-back',
                'name_hu' => 'Egyiptomi tarot hátlap',
                'name_en' => 'Egyptian tarot back',
                'description_hu' => 'Szárnyas szkarabeusz és Hórusz szeme.',
                'description_en' => 'Winged scarab and the Eye of Horus.',
                'type' => CardPack::TYPE_CARD_BACK,
                'polarity' => null,
                'card_count' => 1,
                'style' => 'egyptian-temple',
                'owner' => 'AstroTarot',
                'preview_path' => $backFile,
                'asset_path' => $backFile,
                'is_active' => true,
                'is_default' => false,
                'sort_order' => $sort,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $sort += 10;
        }

        if (! DB::table('card_packs')->where('slug', $slug)->exists()) {
            $deckPath = public_path("card-pack/{$slug}/deck.json");
            $deck = is_file($deckPath)
                ? json_decode((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($deckPath)), true)
                : [];
            $count = is_array($deck['figures'] ?? null) ? count($deck['figures']) : 0;
            $preview = is_file(public_path("card-pack/{$slug}/figures/00-the-fool.png"))
                ? "card-pack/{$slug}/figures/00-the-fool.png"
                : null;
            $meaningGroupId = Schema::hasColumn('card_packs', 'meaning_group_id')
                ? DB::table('card_packs')->where('slug', 'tarot')->value('meaning_group_id')
                : null;

            DB::table('card_packs')->insert([
                'slug' => $slug,
                'name_hu' => 'Egyiptomi tarot',
                'name_en' => 'Egyptian tarot',
                'description_hu' => 'A tarot lapnevei egyiptomi istenekkel, szent állatokkal és jelképekkel. Nagy arkánum, a négy szín ásztól nyolcasig, és a Kérdező.',
                'description_en' => 'Tarot titles painted with Egyptian gods, sacred animals, and emblems. Majors, each suit from ace through eight, and the significator.',
                'type' => CardPack::TYPE_TAROT,
                'polarity' => null,
                'card_count' => $count,
                'style' => 'egyptian-temple',
                'owner' => 'AstroTarot',
                'meaning_group_id' => $meaningGroupId,
                'preview_path' => $preview,
                'asset_path' => 'card-pack/'.$slug,
                'is_active' => true,
                'is_default' => false,
                'sort_order' => $sort,
                'default_card_back_id' => $backId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $pack = CardPack::query()->where('slug', $slug)->first();
        if ($pack !== null && ! $pack->cards()->exists()) {
            app(PackCardImporter::class)->importPack($pack);
        }
    }

    public function down(): void
    {
        DB::table('card_packs')->whereIn('slug', [
            'egyiptomi-tarot',
            'egyiptomi-tarot-back',
        ])->delete();
    }
};
