<!DOCTYPE html>
<html>
<head>
    <title>Member List</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #28a745; color: white; }
    </style>
</head>
<body>
    <h2>Member List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>CODE MEMBER</th>
                <th>NAME MEMBER</th>
                <th>ADDRESS</th>
                <th>TELEFONE</th>
                <th>CREATED AT</th>
                <th>UPDATED AT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td>{{ $member->id }}</td>
                <td>{{ $member->code_member }}</td>
                <td>{{ $member->name_member }}</td>
                <td>{{ $member->address }}</td>
                <td>{{ $member->telefone }}</td>
                <td>{{ date('d-m-Y h:i A', strtotime($member->created_at)) }}</td>
                <td>{{ date('d-m-Y h:i A', strtotime($member->updated_at)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
