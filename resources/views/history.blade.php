<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle History</title>

    @vite(['resources/css/battle.css'])
    @vite(['resources/css/history.css'])

</head>
<body>

<div class="container">
    <h1>📜 Hall of Records 📜</h1>

    <table>
        <thead>
        <tr>
            <th>Battle ID</th>
            <th>Winner</th>
            <th>Turns Played</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        @foreach($battles as $battle)
            <tr>
                <td>
                    <a href="/history/{{ $battle->id }}" style="color: #63b3ed; text-decoration: none; font-weight: bold;">
                        🔍 View #{{ $battle->id }}
                    </a>
                </td>
                <td>
                    @if($battle->winner === 'Draw')
                        🤝 Draw
                    @elseif($battle->winner === 'Kratos')
                        🪓 Kratos
                    @else
                        🐉 Monster
                    @endif
                </td>
                <td>{{ $battle->turns_played }}</td>
                <td>{{ $battle->created_at->format('M d, Y - H:i') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="pagination-links">
        {{ $battles->links() }}
    </div>

    <a href="/play" class="btn" style="background-color: #48bb78;">Start a New Battle ⚔️</a>
</div>

</body>
</html>
