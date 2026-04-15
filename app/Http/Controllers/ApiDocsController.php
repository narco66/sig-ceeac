<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Laravel\Sanctum\PersonalAccessToken;

class ApiDocsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'verified'];
    }

    public function index(Request $request)
    {
        $user   = $request->user();
        $tokens = $user->tokens()->orderByDesc('created_at')->get();
        $baseUrl = config('app.url') . '/api/v1';

        return view('api.docs', compact('tokens', 'baseUrl'));
    }

    public function createToken(Request $request)
    {
        $request->validate([
            'token_name' => ['required', 'string', 'max:80'],
        ]);

        if ($request->user()->tokens()->count() >= 5) {
            return back()->withErrors(['token_name' => 'Maximum 5 tokens autorisés. Révoquez un token existant.']);
        }

        $token = $request->user()->createToken($request->token_name, ['use-api']);

        return back()->with('new_token', $token->plainTextToken)
                     ->with('success', "Token « {$request->token_name} » créé.");
    }

    public function revokeToken(Request $request, PersonalAccessToken $token)
    {
        abort_unless($token->tokenable_id === $request->user()->id, 403);
        $token->delete();

        return back()->with('success', 'Token révoqué.');
    }
}
