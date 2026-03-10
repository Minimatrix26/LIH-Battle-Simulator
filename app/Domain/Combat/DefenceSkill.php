<?php

namespace App\Domain\Combat;

interface DefenceSkill {
    public function getName(): string;
    public function getActivationChance(): int;
    public function applyDefence(int $incomingDamage): int;
}
