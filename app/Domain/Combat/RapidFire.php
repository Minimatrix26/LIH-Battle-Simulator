<?php

namespace App\Domain\Combat;

use App\Domain\Combat\AttackSkill;

class RapidFire implements AttackSkill
{

    public function getName(): string
    {
        return "Rapid Fire";
    }

    public function getActivationChance(): int
    {
        return 15;
    }

    public function getStrikes(): int
    {
        return 2;
    }
}
