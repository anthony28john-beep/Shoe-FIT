<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a, #333);
            font-family: 'Poppins', sans-serif;
            padding: 50px 15px;
            color: #fff;
        }

        .receipt-box {
            max-width: 550px;
            margin: auto;
            background: #ffffff;
            color: #333;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header i {
            font-size: 60px;
            color: #007bff;
            margin-bottom: 10px;
        }

        .receipt-title {
            font-size: 28px;
            font-weight: 700;
        }

        .info p {
            font-size: 16px;
            margin: 10px 0;
            padding: 10px 0;
            border-bottom: 1px solid #e6e6e6;
        }

        .info p:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 600;
            color: #555;
        }

        .btn-back {
            display: block;
            text-align: center;
            padding: 12px;
            background: #0070ba;
            color: white;
            margin-top: 25px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #005a94;
        }
    </style>
</head>
<body>

<div class="receipt-box">
    <div class="receipt-header">
        <i class="fa-solid fa-receipt"></i>
        <div class="receipt-title">Order Receipt</div>
    </div>

    <div class="info">

        <p><span class="label">Order Number:</span> {{ $order->order_number }}</p>

        <p><span class="label">Name:</span> {{ $order->name }}</p>

        <p><span class="label">Address:</span> 
            {{ $order->address }}, {{ $order->city }}, {{ $order->barangay }}
        </p>

        <p><span class="label">ZIP:</span> {{ $order->zip }}</p>

        <p><span class="label">Total Amount:</span> ${{ number_format($order->total, 2) }}</p>

        <p><span class="label">Status:</span> {{ $order->status }}</p>

        <p><span class="label">Date:</span> {{ $order->created_at->format('Y-m-d H:i') }}</p>

    </div>

    <a href="/dashboard" class="btn-back">
        <i class="fa-solid fa-house"></i> Back to Home
    </a>
</div>

</body>
</html>
