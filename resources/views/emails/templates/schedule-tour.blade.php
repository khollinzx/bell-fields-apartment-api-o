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
    <p> Hey {{$admin_name}}</p>
    <p>A client would love to have a tour of an apartment.</p>

    <div class="summary">
        <h3>Schedule Details</h3>
        <ul>
            <li><strong>Name: </strong> {{$name}}</li>
            <li><strong>Email: </strong> {{$email}}</li>
            <li><strong>Phone: </strong> {{$phone}}</li>
            <li><strong>Time: </strong> {{$time}}</li>
            <li><strong>Date: </strong> {{$date}}</li>
            <li><strong>Apartment: </strong> {{$apartment}}</li>
        </ul>
    </div>
    <p>Kindly reach out to the client.</p>
    <p>Best Regards.</p>
</div>
</body>
</html>
