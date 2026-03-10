<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle #{{ $battle->id }} Details</title>
    @vite(['resources/css/battle.css'])
</head>
<body>

<div class="container">
    <h1>⚔️ Battle Record #{{ $battle->id }} ⚔️</h1>

    <div class="winner-banner {{ $battle->winner === 'Draw' ? 'draw-banner' : '' }}">
        @if($battle->winner === 'Draw')
            ⚖️ This battle ended in a Draw after {{ $battle->turns_played }} turns!
        @else
            🏆 {{ $battle->winner }} was the Victor after {{ $battle->turns_played }} turns! 🏆
        @endif
        <div style="font-size: 1rem; margin-top: 0.5rem; font-weight: normal;">
            Fought on: {{ $battle->created_at->format('M d, Y - H:i') }}
        </div>
    </div>

    <div class="stats-grid">
        <div class="character-card" style="border-top-color: #e53e3e;">
            <h3>Kratos (Starting Stats)</h3>
            <ul>
                <li><strong>Health:</strong> {{ $battle->kratos_health }}</li>
                <li><strong>Strength:</strong> {{ $battle->kratos_strength }}</li>
                <li><strong>Defence:</strong> {{ $battle->kratos_defence }}</li>
                <li><strong>Speed:</strong> {{ $battle->kratos_speed }}</li>
                <li><strong>Luck:</strong> {{ $battle->kratos_luck }}%</li>
            </ul>
        </div>

        <div class="character-card" style="border-top-color: #38a169;">
            <h3>Wild Monster (Starting Stats)</h3>
            <ul>
                <li><strong>Health:</strong> {{ $battle->monster_health }}</li>
                <li><strong>Strength:</strong> {{ $battle->monster_strength }}</li>
                <li><strong>Defence:</strong> {{ $battle->monster_defence }}</li>
                <li><strong>Speed:</strong> {{ $battle->monster_speed }}</li>
                <li><strong>Luck:</strong> {{ $battle->monster_luck }}%</li>
            </ul>
        </div>
    </div>

    <h2>Combat Archive</h2>
    <div class="combat-log">
        @foreach($battle->logs as $log)
            <div class="turn-entry">
                <span class="turn-number">Turn {{ $log->turn_number }}:</span><br>
                {{ $log->log_message }}
            </div>
        @endforeach
    </div>

    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="/history" class="btn" style="background-color: #718096; width: auto; padding: 1rem 2rem;">⬅️ Back to History</a>
        <a href="/play" class="btn" style="background-color: #48bb78; width: auto; padding: 1rem 2rem;">Start New Battle ⚔️</a>
    </div>
</div>

</body>
</html>
