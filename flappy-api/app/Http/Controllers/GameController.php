<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Score;
use App\Models\Season;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function season()
    {
        return $this->openSeason();
    }

    public function seasons()
    {
        return Season::orderBy('id')->get(['id', 'name', 'starts_at', 'ends_at']);
    }

    public function storePlayer(Request $request)
    {
        $name = trim($request->validate(['name' => 'required|string|max:25'])['name']);
        abort_if(mb_strlen($name) < 2, 422, 'Pseidonīmam jābūt vismaz 2 simbolus garam.');

        return Player::firstOrCreate(['name' => $name])->only(['id', 'name']);
    }

    public function leaderboard(Request $request)
    {
        $v = $request->validate([
            'scope' => 'nullable|in:season,all',
            'seasonId' => 'nullable|integer|exists:seasons,id',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);
        $season = isset($v['seasonId']) ? Season::find($v['seasonId']) : $this->openSeason();

        $rows = Score::with('player:id,name', 'season:id,name')
            ->when(($v['scope'] ?? 'season') === 'season', fn ($q) => $q->where('season_id', $season->id))
            ->orderByDesc('score')->orderBy('played_at')
            ->limit($v['limit'] ?? 10)
            ->get()
            ->map(fn ($s) => [
                'name' => $s->player->name,
                'score' => $s->score,
                'played_at' => $s->played_at,
                'season' => $s->season->name,
            ]);

        return ['season' => $season->only(['id', 'name', 'starts_at']), 'rows' => $rows];
    }

    public function storeScore(Request $request)
    {
        $data = $request->validate([
            'score' => 'required|integer|min:0|max:1000000',
        ]);
        $season = $this->openSeason();
        $player = $request->user('sanctum') ?? abort(401, 'Nepieciešams pieteikties.');

        $score = Score::create([
            'player_id' => $player->id,
            'season_id' => $season->id,
            'score' => $data['score'],
            'played_at' => now(),
        ]);

        $rank = Score::where('season_id', $season->id)
            ->where(fn ($q) => $q->where('score', '>', $score->score))
            ->count() + 1;

        return [
            'id' => $score->id,
            'seasonId' => $season->id,
            'score' => $score->score,
            'rank' => $rank,
            'best' => (int) Score::where('season_id', $season->id)
                ->where('player_id', $player->id)->max('score'),
        ];
    }

    private function openSeason(): Season
    {
        return Season::whereNull('ends_at')->first() ?? abort(409, 'Nav aktīvas sezonas');
    }   
}
