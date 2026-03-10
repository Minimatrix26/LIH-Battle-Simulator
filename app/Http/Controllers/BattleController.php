<?php

namespace App\Http\Controllers;

use App\Domain\Combat\BattleManager;
use App\Domain\Combat\Hero;
use App\Domain\Combat\MagicArmour;
use App\Domain\Combat\Monster;
use App\Domain\Combat\RapidFire;
use App\Models\Battle;
use App\Models\BattleLog;
use Illuminate\Http\Request;

class BattleController extends Controller
{
    public function play() {
        // 1. Init characters
        $kratos = new Hero();
        $kratos->addAttackSkill(new RapidFire());
        $kratos->addDefenceSkill(new MagicArmour());

        $monster = new Monster();

        // 2. Save initial stats to DB
        $battleRecord = Battle::create([
            'kratos_health' => $kratos->health, 'kratos_strength' => $kratos->strength,
            'kratos_defence' => $kratos->defence, 'kratos_speed' => $kratos->speed,
            'kratos_luck' => $kratos->luck,
            'monster_health' => $monster->health, 'monster_strength' => $monster->strength,
            'monster_defence' => $monster->defence, 'monster_speed' => $monster->speed,
            'monster_luck' => $monster->luck,
            'turns_played' => 0,
        ]);

        // 3. Fight
        $manager = new BattleManager();
        $result = $manager->fight($kratos, $monster);

        // 4. Save Logs and Update Winner
        foreach ($result['logs'] as $turnNumber => $logMessage) {
            BattleLog::create([
                'battle_id' => $battleRecord->id,
                'turn_number' => $turnNumber,
                'log_message' => $logMessage
            ]);
        }

        $battleRecord->update([
            'winner' => $result['winner'],
            'turns_played' => $result['turns']
        ]);

        // 5. Output raw JSON for now (we can build a visual view later)
//        return response()->json([
//            'status' => 'Battle Over',
//            'winner' => $result['winner'],
//            'total_turns' => $result['turns'],
//            'combat_log' => $result['logs']
//        ]);

        // 5.1 Pass data to a Blade view

        return view('battle', [
            'battle' => $battleRecord, // Passes the database record (initial stats)
            'combatLog' => $result['logs'],
            'winner' => $result['winner'],
            'totalTurns' => $result['turns']
        ]);
    }

    public function history() {
        // Fetch battles, ordered from newest to first
        // Using pagination so it doesn't load tons of battles at once

        $battles = Battle::orderBy('created_at', 'desc')->paginate(10);

        return view('history', [
            'battles' => $battles
        ]);
    }

    public function show($id)
    {
        // Find the specific battle, or throw a 404 error if it doesn't exist
        // We also "eager load" the logs and order them by turn number
        $battle = Battle::with(['logs' => function($query) {
            $query->orderBy('turn_number', 'asc');
        }])->findOrFail($id);

        return view('show', [
            'battle' => $battle
        ]);
    }
}
