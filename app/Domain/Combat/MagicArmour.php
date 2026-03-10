<?php

namespace App\Domain\Combat;

use App\Domain\Combat\DefenceSkill;

class MagicArmour implements DefenceSkill
{

    public function getName(): string
    {
        return "Magic Armour";
    }

    public function getActivationChance(): int
    {
        return 15;
    }

    public function applyDefence(int $incomingDamage): int
    {
        return (int) $incomingDamage / 2;
    }
}
