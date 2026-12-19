<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Unresolved Ticket Reminder</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <p>Dear {{$name}}</p>

    <p>
        The following support tickets have been open for more than 20 days and require your attention for escalation and follow-up:
    </p>

    <table>
        <thead>
            <tr>
                <th>Ticket Number</th>
                <th>Created At</th>
                <th>Subject</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($complaints as $complaint)
                <tr>
                    <td>{{ $complaint->complaint_num }}</td>
                    <td>@if(!empty(Arr::get($complaint,'created_at')))
                        {{ date(config('constants.date_time_format'), strtotime(Arr::get($complaint, 'created_at'))) }}
                        @endif
                    </td>
                    <td>{{ $complaint->title ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Please take the necessary actions to ensure timely resolution or escalation.</p>

    <p>Thank you,<br>
    Speak Up Acme Support System</p>
</body>
</html>
