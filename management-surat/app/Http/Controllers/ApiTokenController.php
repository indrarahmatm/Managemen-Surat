<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiTokenController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()->canManageApiToken(), 403, 'Anda tidak memiliki izin token API.');

        return view('api-token.edit', [
            'hasToken' => (bool) $request->user()->api_token,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageApiToken(), 403, 'Anda tidak memiliki izin token API.');

        $token = $request->user()->generateApiToken();

        ActivityLog::record('api_token_generate', 'Membuat token API baru', $request->user());

        return redirect()->route('api-token.edit')->with('token', $token);
    }

    public function destroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()->canManageApiToken(), 403, 'Anda tidak memiliki izin token API.');

        $request->user()->revokeApiToken();

        ActivityLog::record('api_token_revoke', 'Mencabut token API', $request->user());

        return redirect()->route('api-token.edit')->with('success', 'Token API dicabut.');
    }
}
