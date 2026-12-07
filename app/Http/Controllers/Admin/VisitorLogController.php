<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitorPageView;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorLogController extends Controller
{
    public function index(Request $request): View
    {
        $kind = $request->string('kind')->toString();
        $visits = VisitorPageView::query()
            ->select('visit_id')
            ->selectRaw('MAX(id) as last_id')
            ->when($kind === 'bot', fn ($query) => $query->where('is_bot', true))
            ->when($kind === 'human', fn ($query) => $query->where('is_bot', false))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.addcslashes($request->string('q')->toString(), '%_\\').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('email', 'like', $term)
                        ->orWhere('ip', 'like', $term)
                        ->orWhere('path', 'like', $term)
                        ->orWhere('url', 'like', $term)
                        ->orWhere('referrer', 'like', $term)
                        ->orWhere('city', 'like', $term)
                        ->orWhere('country', 'like', $term)
                        ->orWhere('browser', 'like', $term);
                });
            })
            ->groupBy('visit_id')
            ->orderByDesc('last_id')
            ->paginate(20)
            ->withQueryString();

        $ids = collect($visits->items())->pluck('visit_id')->filter()->values();
        $pages = VisitorPageView::query()
            ->whereIn('visit_id', $ids)
            ->orderBy('id')
            ->get()
            ->groupBy('visit_id');

        return view('admin.visitors.index', [
            'visits' => $visits,
            'pages' => $pages,
        ]);
    }

    public function show(string $visit): View
    {
        $pages = VisitorPageView::query()
            ->where('visit_id', $visit)
            ->orderBy('id')
            ->get();
        abort_if($pages->isEmpty(), 404);

        return view('admin.visitors.show', [
            'pages' => $pages,
            'visit' => $pages->first(),
        ]);
    }
}
