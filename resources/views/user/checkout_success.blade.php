<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a, #333);
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }

        .success-container {
            max-width: 600px;
            margin: 80px auto;
            background: #ffffff;
            color: #333;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .success-icon {
            font-size: 70px;
            color: #28a745;
            margin-bottom: 15px;
        }

        h2 {
            font-weight: 700;
        }

        .msg-box {
            background: #eaffea;
            border-left: 6px solid #28a745;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            font-size: 18px;
        }

        .btn-custom {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-orders {
            background: #0070ba;
            color: #fff;
        }

        .btn-orders:hover {
            background: #005a94;
        }

        .btn-receipt {
            background: #28a745;
            color: white;
        }

        .btn-receipt:hover {
            background: #1e7e34;
        }
    </style>
</head>
<body>

<div class="success-container">
    <div class="success-icon">
        <i class="fa-solid fa-circle-check"></i>
    </div>

    <h2>Payment Successful!</h2>

    <div class="msg-box">
        Your payment has been processed. Thank you for shopping at <strong>ShoeFIT</strong>!
    </div>

    <a href="/orders" class="btn-custom btn-orders">
        <i class="fa-solid fa-box"></i> View My Orders
    </a>

    <a href="/receipt" class="btn-custom btn-receipt">
        <i class="fa-solid fa-receipt"></i> View Receipt
    </a>
</div>

</body>
</html>
