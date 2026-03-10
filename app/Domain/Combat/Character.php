<?php

namespace App\Domain\Combat;

abstract class Character {

    public string $name;
    public int $health;
    public int $strength;
    public int $defence;
    public int $speed;
    public int $luck;
    public array $attackSkills = [];
    public array $defenceSkills = [];

    public function __construct(string $name, array $stats) {
        $this->name = $name;
        $this->health = rand($stats['health'][0], $stats['strength'][1]);
        $this->strength = rand($stats['strength'][0], $stats['strength'][1]);
        $this->defence = rand($stats['defence'][0], $stats['defence'][1]);
        $this->speed = rand($stats['speed'][0], $stats['speed'][1]);
        $this->luck = rand($stats['luck'][0], $stats['luck'][1]);
    }

    public function isLucky(): bool {
        return rand(1, 100) <= $this->luck;
    }

    public function isAlive(): bool {
        return $this->health > 0;
    }

    public function addAttackSkill(AttackSkill $skill): void {
        $this->attackSkills[] = $skill;
    }

    public function addDefenceSkill(DefenceSkill $skill): void {
        $this->defenceSkills[] = $skill;
    }
}
