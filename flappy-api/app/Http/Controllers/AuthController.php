<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:25',
            'password' => 'required|string|min:4|max:100',
        ]);


        $player = Player::firstOrNew(['name' => trim($data['name'])]);

        if ($player->exists && $player->password) {
            throw ValidationException::withMessages(['name' => 'Šis pseidonīms jau aizņemts.']);
        }

        $player->password = $data['password'];
        $player->save();

        return $this->token($player);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        $player = Player::where('name', trim($data['name']))->first();

        if (! $player || ! $player->password || ! Hash::check($data['password'], $player->password)) {
            throw ValidationException::withMessages(['name' => 'Nepareizs pseidonīms vai parole.']);
        }

        return $this->token($player);
    }

    private function token(Player $player)
    {
        return [
            'token' => $player->createToken('game')->plainTextToken,
            'id' => $player->id,
            'name' => $player->name,
        ];
    }
}
