<?php

namespace App\Domain\Combat;

class BattleManager {
    private array $logs = [];
    private string $winner = "Draw";
    private int $turns = 0;

    public function fight(Character $p1, Character $p2): array {
        $attacker = $this->determineFirstAttacker($p1, $p2);
        $defender = ($attacker === $p1) ? $p2 : $p1;

        while ($p1->isAlive() && $p2->isAlive() && $this->turns < 15) {
            $this->turns++;
            $turnLogs = [];

            $this->executeTurn($attacker, $defender, $turnLogs);
            $this->logs[$this->turns] = implode(" ", $turnLogs);

            if (!$defender->isAlive()) {
                $this->winner = $attacker->name;
                break;
            }

            // Swap roles
            $temp = $attacker;
            $attacker = $defender;
            $defender = $temp;
        }

        if ($this->winner === "Draw" && (!$p1->isAlive() || !$p2->isAlive())) {
            $this->winner = $p1->isAlive() ? $p1->name : $p2->name;
        }

        return ['logs' => $this->logs, 'winner' => $this->winner, 'turns' => $this->turns];
    }

    private function determineFirstAttacker(Character $p1, Character $p2): Character {
        if ($p1->speed > $p2->speed) return $p1;
        if ($p2->speed > $p1->speed) return $p2;
        if ($p1->luck > $p2->luck) return $p1;
        if ($p2->luck > $p1->luck) return $p2;

        // If none of these criteria works, apply coinflip tiebreaker
        return rand(0, 1) === 0 ? $p1 : $p2;
    }

    private function executeTurn(Character $attacker, Character $defender, array &$turnLogs): void {
        $turnLogs[] = "{$attacker->name} attacks {$defender->name}, ";

        $strikes = 1;
        foreach ($attacker->attackSkills as $skill) {
            if (rand(1, 100) <= $skill->getActivationChance()) {
                $turnLogs[] = "{$attacker->name} used {$skill->getName()} skill!";
                $strikes = $skill->getStrikes();
            }
        }

        for ($i = 0; $i < $strikes; ++$i) {
            if ($strikes > 1) {
                $turnLogs[] = "Strike " . ($i + 1) . ":";
            }

            if ($defender->isLucky()) {
                $turnLogs[] = "{$defender->name} got lucky and dodged! 0 damage done.";
                continue; // Skip the rest of the strike
            }

            $damage = max(0, $attacker->strength - $defender->defence);

            foreach ($defender->defenceSkills as $skill) {
                if (rand(1, 100) <= $skill->getActivationChance()) {
                    $turnLogs[] = "{$defender->name} used {$skill->getName()} skill!";
                    $damage = $skill->applyDefence($damage);
                }
            }

            $defender->health -= $damage;
            $health_left = max(0, $defender->health);
            $turnLogs[] = "Damage: {$damage}. {$defender->name} health: {$health_left}";

            if (!$defender->isAlive()) break; // Stop striking if defender is dead
        }
    }
}
