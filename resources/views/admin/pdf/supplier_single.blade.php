<!DOCTYPE html>
<html>
<head>
    <title>Supplier Details</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { text-align: left; border-bottom: 2px solid #ddd; padding-bottom: 10px; font-size: 16px; margin-bottom: 0px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 10px 0; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; font-size: 14px; margin-bottom: 5px; display: block; }
        .value { color: #333; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td>
                <span class="label">ID</span>
                <span class="value">{{ $supplier->id }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Supplier Name</span>
                <span class="value">{{ $supplier->name_supplier }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Supplier Telefone</span>
                <span class="value">{{ $supplier->telefone }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Supplier Address</span>
                <span class="value">{{ $supplier->address }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Created At</span>
                <span class="value">{{ date('d-m-Y h:i A', strtotime($supplier->created_at)) }}</span>
            </td>
        </tr>
        <tr>
            <td style="border-bottom: none;">
                <span class="label">Updated At</span>
                <span class="value">{{ date('d-m-Y h:i A', strtotime($supplier->updated_at)) }}</span>
            </td>
        </tr>
    </table>
</body>
</html>
