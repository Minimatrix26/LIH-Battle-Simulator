<?php

use App\Domain\Combat\Hero;
use App\Domain\Combat\MagicArmour;
use App\Domain\Combat\RapidFire;

test('Kratos initializes within the correct stat boundaries', function () {
   $kratos = new Hero();

    expect($kratos->health)->toBeBetween(65, 100)
        ->and($kratos->strength)->toBeBetween(75, 90)
        ->and($kratos->defence)->toBeBetween(40, 50)
        ->and($kratos->speed)->toBeBetween(40, 50)
        ->and($kratos->luck)->toBeBetween(10, 20);
});

test('magic armour accurately halves incoming damage', function () {
    $armour = new MagicArmour();

    $damageTaken = $armour->applyDefence(14);

    expect($damageTaken)->toBe(7);
});

test('rapid fire always grants exactly two strikes', function () {
    $rapidFire = new RapidFire();

    expect($rapidFire->getStrikes())->toBe(2);
});
