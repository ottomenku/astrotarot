<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\ReadingSession;
use App\Services\GameConfigService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReadingChooseSpreadController extends Controller
{
    public function __invoke(Request $request, GameConfigService $games): JsonResponse
    {
        $data = $request->validate([
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'question' => ['nullable', 'string', 'max:280'],
            'locale' => ['nullable', 'string', 'in:hu,en'],
            'session_id' => ['nullable', 'uuid'],
        ]);

        $game = Game::query()->active()->find($data['game_id']);
        if ($game === null) {
            return response()->json([
                'error' => app()->getLocale() === 'en'
                    ? 'This spread is not available.'
                    : 'Ez a kirakás nem elérhető.',
            ], 422);
        }

        $locale = $data['locale'] ?? (app()->getLocale() === 'en' ? 'en' : 'hu');
        $user = $request->user();
        $incoming = trim((string) ($data['question'] ?? ''));
        $session = null;
        $publicId = trim((string) ($data['session_id'] ?? ''));
        if ($publicId !== '') {
            $session = ReadingSession::query()->where('public_id', $publicId)->first();
            if ($session === null) {
                return response()->json([
                    'error' => $locale === 'en'
                        ? 'This reading session was not found.'
                        : 'Ez a kifejtés nem található.',
                ], 422);
            }
            if ($session->user_id !== null && (int) $session->user_id !== (int) ($user?->id ?? 0)) {
                return response()->json([
                    'error' => $locale === 'en'
                        ? 'This reading belongs to another account.'
                        : 'Ez a kifejtés egy másik fiókhoz tartozik.',
                ], 403);
            }
        }

        $question = $incoming !== '' ? $incoming : (string) ($session?->question ?? '');
        $fields = [
            'user_id' => $session?->user_id ?? $user?->id,
            'game_id' => $game->id,
            'locale' => $locale,
            'question' => mb_substr($question, 0, 280),
            'category' => null,
            'dimension' => null,
            'spread_chosen' => true,
            'llm_session_id' => null,
            'llm_reply_id' => null,
        ];

        if ($session === null) {
            $session = ReadingSession::query()->create($fields + ['cards' => []]);
        } else {
            $session->turns()->where('kind', '!=', 'classify')->delete();
            $session->update($fields);
        }

        $types = is_array($game->spread_types) ? $game->spread_types : [];
        $dimensions = is_array($game->spread_dimensions) ? $game->spread_dimensions : [];

        return response()->json([
            'status' => 'ready',
            'session_id' => $session->public_id,
            'spread_chosen' => true,
            'game' => $games->homepage($locale, ['game' => $game->id]),
            'needs_user' => $game->sendsAstro(Game::ASTRO_DATA_PERSONAL),
            'needs_relation' => $game->sendsAstro(Game::ASTRO_DATA_RELATIONS)
                && (in_array(Game::SPREAD_RELATION, $types, true) || in_array(Game::DIMENSION_REL, $dimensions, true)),
            'has_user' => $user?->birth_at !== null,
            'profiles' => $user === null
                ? []
                : $user->birthProfiles()->orderBy('label')->get(['id', 'label'])->all(),
        ]);
    }
}
