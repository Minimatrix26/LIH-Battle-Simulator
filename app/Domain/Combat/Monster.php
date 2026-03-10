<?php

namespace App\Domain\Combat;

use App\Domain\Combat\Character;

class Monster extends Character {
    public function __construct() {
        parent::__construct("Wild Monster", [
            'health' => [50, 80], 'strength' => [55, 80],
            'defence' => [50, 70], 'speed' => [40, 60],
            'luck' => [30, 45]
        ]);
    }
}
