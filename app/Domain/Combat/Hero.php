<?php

namespace App\Domain\Combat;

use App\Domain\Combat\Character;

class Hero extends Character {

    public function __construct()
    {
        parent::__construct("Kratos", [
            'health' => [65, 100], 'strength' => [75, 90],
            'defence' => [40, 50], 'speed' => [40, 50],
            'luck' => [10, 20]
        ]);
    }

}
