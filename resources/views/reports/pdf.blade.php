<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit Report</title>
    <style>
        body { font-family: Arial,sans-serif; font-size: 13px;}
        table {width: 100%; border-collapse: collapse; margin-top: 10px;}
        th, td {border: 1px solid #000; padding: 6px;}
        th{background-color: #eee;}
    </style>
</head>
<body>
    <h3 style="text-align:center;">Fruit Sales Report</h3>
    <p style="text-align: center;">Generated: {{ now()->format('F,d,Y - h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($fruits as $fruit)
                <tr>
                    <td>{{ $fruit->name }}</td>
                    <td>{{ $fruit->category }}</td>
                    <td>{{ number_format($fruit->price , 2) }}</td>
                    <td>{{ $fruit->stock }} kg</td>
                    <td>{{ $fruit->is_available ? 'Available' : 'Out of stock' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;"> No Fruits Found</td>
                </tr>
            @endforelse        
        </tbody>
    </table>
    
</body>
</html>