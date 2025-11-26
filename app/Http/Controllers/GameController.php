<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'score' => 'required|integer|min:0',
            'questions' => 'required|integer|min:0',
            'time_seconds' => 'required|integer|min:0',
            'level' => 'nullable|string|max:100',
            'distance' => 'nullable|integer|min:0',
        ]);

        // Se estiver usando autenticação, você pode ligar o user_id automaticamente
        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
        }

        $game = Game::create($data);

        return response()->json(['success' => true, 'game' => $game], 201);
    }

    public function index()
    {
        $games = Game::orderBy('score', 'desc')
            ->orderBy('time_seconds', 'asc') // menor tempo primeiro em caso de empate
            ->orderBy('id', 'asc')           // opcional: desempate final
            ->get();

        return view('tabela')->with('games', $games);
    }
}
