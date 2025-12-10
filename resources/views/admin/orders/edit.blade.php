<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1;
            font-family: "Inter", sans-serif;
            padding: 40px 0;
        }

        .admin-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border: 1px solid #e8e1d6;
            transition: 0.25s ease;
        }

        .admin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 26px rgba(0,0,0,0.08);
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a2a44;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #b8a780;
        }

        .info-box {
            background: #faf7f1;
            padding: 15px;
            border-radius: 14px;
            border: 1px solid #e8e1d6;
            margin-bottom: 18px;
        }

        .label-text {
            font-weight: 600;
            color: #1a2a44;
        }

        select.form-select {
            border-radius: 12px;
            border: 1px solid #cfc7bb;
            padding: 12px;
        }

        select:focus {
            border-color: #b8a780;
            box-shadow: 0 0 0 0.2rem rgba(216, 201, 166, 0.35);
        }

        .btn-theme {
            background-color: #d8c9a6;
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            color: #1a2a44;
            border-radius: 14px;
            transition: 0.25s;
        }

        .btn-theme:hover {
            background-color: #cbb78d;
            color: #000;
        }

        .back-btn {
            color: #1a2a44;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="col-lg-7 mx-auto">

        <a href="/admin/orders" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Orders
        </a>

        <div class="admin-card">

            <h2 class="fw-bold text-center mb-4" style="color:#1a2a44;">
                <i class="fa-solid fa-receipt me-2"></i> Edit Order #{{ $order->id }}
            </h2>

            {{-- Order Overview --}}
            <div class="section-title"><i class="fa-solid fa-user"></i> Customer Information</div>
            <div class="info-box">
                <p class="mb-1"><span class="label-text">Customer:</span> {{ $order->full_name }}</p>
                <p class="mb-1"><span class="label-text">Total Price:</span> ₱{{ number_format($order->total_price, 2) }}</p>
            </div>

            {{-- Order Details --}}
            <div class="section-title"><i class="fa-solid fa-box-open"></i> Order Details</div>
            <div class="info-box">
                <p class="mb-1"><span class="label-text">Order Number:</span> {{ $order->order_number }}</p>
                <p class="mb-1"><span class="label-text">Current Status:</span> {{ $order->status }}</p>
                <p class="mb-1"><span class="label-text">Date:</span> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>

            {{-- Update Status --}}
            <div class="section-title"><i class="fa-solid fa-pen-to-square"></i> Update Order Status</div>

            <form action="/admin/orders/{{ $order->id }}" method="POST">
                @csrf
                @method('PUT')

                <label class="label-text mb-2">Status:</label>
                <select name="status" class="form-select">
                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="To Ship" {{ $order->status == 'To Ship' ? 'selected' : '' }}>To Ship</option>
                    <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Out for Delivery" {{ $order->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                    <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="Returned / Refund" {{ $order->status == 'Returned / Refund' ? 'selected' : '' }}>Returned / Refund</option>
                </select>

                <div class="text-center mt-4">
                    <button type="submit" class="btn-theme">
                        <i class="fa-solid fa-check me-2"></i> Update Status
                    </button>
                </div>
            </form>

        </div>

    </div>
</div>

</body>
</html>
