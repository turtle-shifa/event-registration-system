<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h3>Registration List</h3>
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Event</th>
                <th>Status</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $reg)
                <tr>
                    <td>{{ $reg->unique_code }}</td>
                    <td>{{ $reg->participant->name }}</td>
                    <td>{{ $reg->participant->email }}</td>
                    <td>{{ $reg->participant->phone }}</td>
                    <td>{{ $reg->event->name }}</td>
                    <td>{{ $reg->status }}</td>
                    <td>{{ $reg->registered_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>