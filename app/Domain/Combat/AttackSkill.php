<?php

namespace App\Domain\Combat;

interface AttackSkill {
    public function getName(): string;
    public function getActivationChance(): int;
    public function getStrikes(): int;
}
