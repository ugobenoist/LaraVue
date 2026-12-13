<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        ApiKey::create([
            'uuid' => 'key-'.Str::uuid(),
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'key' => Str::random(40),
        ]);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->back();
    }
}
