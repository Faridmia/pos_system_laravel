<!DOCTYPE html>
<html>
<head>
    <title>Supplier List</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #28a745; color: white; }
    </style>
</head>
<body>
    <h2>Supplier List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SUPPLIER NAME</th>
                <th>SUPPLIER TELEFONE</th>
                <th>SUPPLIER ADDRESS</th>
                <th>CREATED AT</th>
                <th>UPDATED AT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->id }}</td>
                <td>{{ $supplier->name_supplier }}</td>
                <td>{{ $supplier->telefone }}</td>
                <td>{{ $supplier->address }}</td>
                <td>{{ date('d-m-Y h:i A', strtotime($supplier->created_at)) }}</td>
                <td>{{ date('d-m-Y h:i A', strtotime($supplier->updated_at)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
