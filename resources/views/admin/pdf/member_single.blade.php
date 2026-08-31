<!DOCTYPE html>
<html>
<head>
    <title>Member Details</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { text-align: center; border-bottom: 2px solid #28a745; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { width: 30%; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <h2>Member Details (ID: {{ $member->id }})</h2>
    <table>
        <tr>
            <th>CODE MEMBER</th>
            <td>{{ $member->code_member }}</td>
        </tr>
        <tr>
            <th>NAME MEMBER</th>
            <td>{{ $member->name_member }}</td>
        </tr>
        <tr>
            <th>ADDRESS</th>
            <td>{{ $member->address }}</td>
        </tr>
        <tr>
            <th>TELEFONE</th>
            <td>{{ $member->telefone }}</td>
        </tr>
        <tr>
            <th>CREATED AT</th>
            <td>{{ date('d-m-Y h:i A', strtotime($member->created_at)) }}</td>
        </tr>
        <tr>
            <th>UPDATED AT</th>
            <td>{{ date('d-m-Y h:i A', strtotime($member->updated_at)) }}</td>
        </tr>
    </table>
</body>
</html>
