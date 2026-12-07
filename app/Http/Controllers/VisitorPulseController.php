<?php

namespace App\Http\Controllers;

use App\Models\VisitorPageView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitorPulseController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'token' => ['required', 'string', 'size:64'],
            'event' => ['required', 'in:screen,leave'],
            'screen' => ['nullable', 'string', 'max:32'],
        ]);

        $view = VisitorPageView::query()->find($data['id']);
        if (! $view instanceof VisitorPageView || ! hash_equals($view->pulseToken(), $data['token'])) {
            abort(404);
        }

        $screen = (string) ($data['screen'] ?? '');
        if (preg_match('/^\d{2,5}x\d{2,5}$/', $screen) === 1) {
            $view->screen = $screen;
        }

        if ($data['event'] === 'leave' && $view->left_at === null) {
            $view->left_at = now();
        }

        $view->save();

        return response()->json(['ok' => true]);
    }
}
