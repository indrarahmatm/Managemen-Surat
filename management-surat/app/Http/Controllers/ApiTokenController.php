<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiTokenController extends Controller
{
    public function edit(Request $request): View
    {
        return view('api-token.edit', [
            'hasToken' => (bool) $request->user()->api_token,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $token = $request->user()->generateApiToken();

        return redirect()->route('api-token.edit')->with('token', $token);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->revokeApiToken();

        return redirect()->route('api-token.edit')->with('success', 'Token API dicabut.');
    }
}
