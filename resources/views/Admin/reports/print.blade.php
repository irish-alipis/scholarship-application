<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 24px;
            color: #000;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }

        .meta {
            color: #555;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #888;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .actions {
            margin-bottom: 16px;
        }

        button {
            padding: 6px 14px;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="actions">
        <button onclick="window.print()">Print</button>
        <button onclick="window.close()">Close</button>
    </div>

    <h1>Scholarship Application System: {{ $title }}</h1>
    <div class="meta">
        Period: {{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }} by {{ auth()->user()->name }}<br>
        Records: {{ count($rows) }}
    </div>

    <table>
        @if(count($rows))
            <thead>
                <tr>
                    @foreach(array_keys($rows[0]) as $heading)
                        <th>{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $value)
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td>No records in this date range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>