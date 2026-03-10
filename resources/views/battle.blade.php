<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle Simulator</title>

    @vite(['resources/css/battle.css'])
</head>
<body>

<div class="container">
    <h1>⚔️ Kratos vs Wild Monster ⚔️</h1>

    <div class="winner-banner {{ $winner === 'Draw' ? 'draw-banner' : '' }}">
        @if($winner === 'Draw')
            ⚖️ The battle ended in a Draw after 15 turns!
        @else
            🏆 {{ $winner }} is the Victor after {{ $totalTurns }} turns! 🏆
        @endif
    </div>

    <div class="stats-grid">
        <div class="character-card" style="border-top-color: #e53e3e;">
            <h3>Kratos</h3>
            <ul>
                <li><strong>Health:</strong> {{ $battle->kratos_health }}</li>
                <li><strong>Strength:</strong> {{ $battle->kratos_strength }}</li>
                <li><strong>Defence:</strong> {{ $battle->kratos_defence }}</li>
                <li><strong>Speed:</strong> {{ $battle->kratos_speed }}</li>
                <li><strong>Luck:</strong> {{ $battle->kratos_luck }}%</li>
            </ul>
        </div>

        <div class="character-card" style="border-top-color: #38a169;">
            <h3>Wild Monster</h3>
            <ul>
                <li><strong>Health:</strong> {{ $battle->monster_health }}</li>
                <li><strong>Strength:</strong> {{ $battle->monster_strength }}</li>
                <li><strong>Defence:</strong> {{ $battle->monster_defence }}</li>
                <li><strong>Speed:</strong> {{ $battle->monster_speed }}</li>
                <li><strong>Luck:</strong> {{ $battle->monster_luck }}%</li>
            </ul>
        </div>
    </div>

    <h2>Battle Log</h2>
    <div class="combat-log">
        @foreach($combatLog as $turnNumber => $logMessage)
            <div class="turn-entry">
                <span class="turn-number">Turn {{ $turnNumber }}:</span><br>
                {{ $logMessage }}
            </div>
        @endforeach
    </div>

    <a href="/play" class="btn">Generate New Battle ↻</a>

    <a href="/history" class="btn" style="background-color: #718096; margin-top: 1rem;">📜 View Previous Battles</a>
</div>

</body>
</html>
