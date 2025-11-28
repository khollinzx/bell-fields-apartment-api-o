<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .invoice-container {
            max-width: 800px;
            margin: 40px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #2f3e46;
        }

        .recipient-info {
            margin-bottom: 30px;
        }

        .recipient-info p {
            margin: 4px 0;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #e9ecef;
        }

        table th, table td {
            padding: 14px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            font-size: 15px;
        }

        table td {
            background-color: #fff;
        }

        .summary {
            margin-top: 30px;
            float: right;
            width: 50%;
        }

        .summary table {
            width: 100%;
        }

        .summary td {
            padding: 10px;
            font-size: 16px;
        }

        .summary tr:last-child td {
            font-weight: bold;
            border-top: 2px solid #343a40;
        }

        .text-right {
            text-align: right;
        }

        @media (max-width: 768px) {
            .summary {
                float: none;
                width: 100%;
            }

            table th, table td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="invoice-container">
    <h2>Invoice</h2>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <img src="{{ public_path('images/logo.png') }}" alt="Company Logo" style="height: 60px;">
        </div>
        <div style="text-align: right;">
            <p><strong>Invoice #: </strong>{{ $invoice_number }}</p>
            <p><strong>Date: </strong>{{ \Carbon\Carbon::parse($invoice_date)->format('F j, Y') }}</p>
        </div>
    </div>


    <div class="recipient-info">
        <p><strong>Recipient Name:</strong> {{ $recipient_name }}</p>
        <p><strong>Email:</strong> {{ $recipient_email }}</p>
        <p><strong>Phone:</strong> {{ $recipient_phone }}</p>
        <p><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($check_in)->format('F j, Y')}}</p>
        <p><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($check_out)->format('F j, Y')}}</p>
    </div>

    <table>
        <thead>
        <tr>
            <th>Apartment Name</th>
            <th>No. of Guests</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Total Amount (N)</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item['apartment_name'] }}</td>
                <td>{{ $item['guests'] }}</td>
                <td>{{ $item['price'] }}</td>
                <td>{{ $item['duration'] }} Night(s)</td>
                <td>{{ $item['amount'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="">
        <table>
            <tr>
                <td>Discount:</td>
                <td class="text-right">N{{ $discount }}</td>
            </tr>
            <tr>
                <td>Service Charge:</td>
                <td class="text-right">N{{ $fee }}</td>
            </tr>
            <tr>
                <td>Total:</td>
                <td class="text-right">N{{ $total }}</td>
            </tr>
        </table>
    </div>

    <br>
    <div class="recipient-info">
        <strong>Disclaimer:</strong>
        <p> Kindly download your invoice <a href="{{$link}}">Here</a></p>
    </div>
</div>
</body>
</html>
