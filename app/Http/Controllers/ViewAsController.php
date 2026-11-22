<?php

namespace App\Http\Controllers;

use App\Services\ViewAs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewAsController extends Controller
{
    public function __invoke(Request $request, ViewAs $viewAs): RedirectResponse
    {
        abort_unless($viewAs->realAdmin($request) !== null, 403);

        $choice = (string) $request->input('view_as', '');
        if ($choice === 'logout') {
            $viewAs->restoreGuard();
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home');
        }

        abort_unless(in_array($choice, ViewAs::ROLES, true), 422);

        if ($choice === ViewAs::ADMIN) {
            $request->session()->forget(ViewAs::SESSION_KEY);
        } else {
            $request->session()->put(ViewAs::SESSION_KEY, $choice);
        }

        return redirect()->route('home');
    }
}
