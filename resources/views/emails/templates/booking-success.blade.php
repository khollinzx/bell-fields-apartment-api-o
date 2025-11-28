<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Successful</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 30px;
        }

        h1 {
            color: #28a745;
        }

        .summary, .downloads {
            margin-top: 30px;
        }

        .summary ul {
            list-style: none;
            padding: 0;
        }

        .summary li {
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }

        .downloads a {
            display: inline-block;
            margin-right: 15px;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .downloads a.secondary {
            background-color: #6c757d;
        }

        .button-group {
            margin-top: 40px;
        }

        .button-group a {
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
        }

        .button-group a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Booking Confirmed!</h1>
    <p> Dear {{$recipient_name}}</p>
    <p>Thank you for booking with us. Your transaction was successful and your apartment has been reserved.</p>

    <div class="summary">
        <h3>Booking Details</h3>
        <ul>
            <li><strong>Apartment:</strong> {{$items[0]['apartment_name']}}</li>
            <li><strong>Check-in:</strong> {{\Carbon\Carbon::parse($check_in)->format('F j, Y')}}</li>
            <li><strong>Check-out:</strong> {{\Carbon\Carbon::parse($check_out)->format('F j, Y')}}</li>
            <li><strong>Total Amount:</strong> N{{$total}}</li>
            <li><strong>Booking Reference:</strong> {{$invoice_number}}</li>
        </ul>
    </div>

    <div class="downloads">
        <h3>Download Documents</h3>
        <a href="{{$link}}" class="button-group" target="_blank">Download Invoice (PDF)</a>
        <a href="{{$link}}" class="secondary" target="_blank">Download Apartment Policy</a>
    </div>
</div>
</body>
</html>
