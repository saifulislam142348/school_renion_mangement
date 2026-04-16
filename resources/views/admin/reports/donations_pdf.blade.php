<!DOCTYPE html>
<html>
<head>
    <title>Donor List Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; }
        .total { font-weight: bold; margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Mogra Pals Union High School</h2>
        <h3>SSC Batch 2014 – 12 Year Reunion</h3>
        <h4>Donor List Report</h4>
        <p>Date: {{ date('d M, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Batch</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Given To</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donations as $key => $donation)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $donation->name }}</td>
                <td>{{ $donation->phone }}</td>
                <td>{{ $donation->batch }}</td>
                <td>{{ number_format($donation->amount, 2) }}</td>
                <td>{{ $donation->payment_method }}</td>
                <td>{{ $donation->given_to }}</td>
                <td>{{ $donation->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Collection: ৳ {{ number_format($donations->sum('amount'), 2) }}
    </div>
</body>
</html>
