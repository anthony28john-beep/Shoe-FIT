<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background: #f3efe7 !important; /* Dashboard khaki theme */
            font-family: "Inter", sans-serif;
        }

        .checkout-container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        /* Section Wrapper */
        .section-box {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.10);
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a2a44;
            margin-bottom: 20px;
        }

        label.form-label {
            font-weight: 600;
            color: #1a2a44;
        }

        .form-control {
            border-radius: 12px;
        }

        /* Order Table */
        .order-table th {
            background: #f1ece3;
            color: #1a2a44;
            font-weight: 600;
            border-bottom: 2px solid #d8d2c6;
        }

        .order-table td {
            background: #faf7f1;
            vertical-align: middle;
        }

        /* Summary Box */
        .summary-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.10);
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 17px;
            color: #1a2a44;
        }

        .summary-total {
            font-weight: 800;
            font-size: 20px;
            border-top: 2px solid #d0c7b9;
            padding-top: 12px;
        }

        /* PayPal Button Area */
        .paypal-button-container {
            margin-top: 25px;
        }

        /* Page Header */
        .page-title {
            font-size: 34px;
            font-weight: 900;
            color: #1a2a44;
            margin-bottom: 25px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="checkout-container">

    <h2 class="page-title">Checkout</h2>

    <!-- SHIPPING FORM -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-location-dot me-2"></i>Shipping Information</div>

        <form id="checkoutForm" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">ZIP Code</label>
                <input type="text" name="zip" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Street Address</label>
                <input type="text" name="address" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Barangay</label>
                <input type="text" name="barangay" class="form-control" required>
            </div>
        </form>
    </div>

    <!-- ORDER ITEMS -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-box-open me-2"></i>Your Items</div>

        <table class="table table-bordered order-table">
            <thead>
                <tr>
                    <th style="width: 40%">Product</th>
                    <th style="width: 10%">Qty</th>
                    <th style="width: 20%">Price</th>
                    <th style="width: 20%">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cartItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->product->price, 2) }}</td>
                    <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="summary-box">
        <div class="section-title mb-3"><i class="fa-solid fa-receipt me-2"></i>Order Summary</div>

        <div class="summary-line">
            <span>Subtotal</span>
            <span>${{ number_format($subtotal, 2) }}</span>
        </div>

        <div class="summary-line summary-total">
            <span>Total</span>
            <span>${{ number_format($subtotal, 2) }}</span>
        </div>

        <input type="hidden" id="totalAmount" value="{{ $subtotal }}">

        <div id="paypal-button-container" class="paypal-button-container"></div>
    </div>

</div>

<!-- PayPal SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=Abkm-MS1Jz4P4gaXjEY4MWlzQ3GKfXwRkmxTvuBzf3mKBw7_LPa-wEVZFaVK4vJO204zL1oVVWu73Mlq&currency=USD"></script>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        let total = document.getElementById("totalAmount").value;
        const formData = new FormData(document.getElementById('checkoutForm'));

        return fetch("/paypal/create-order", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                total: total,
                name: formData.get("name"),
                address: formData.get("address"),
                city: formData.get("city"),
                barangay: formData.get("barangay"),
                zip: formData.get("zip")
            })
        })
        .then(res => res.json())
        .then(data => data.id);
    },

    onApprove: function(data, actions) {
        const formData = new FormData(document.getElementById('checkoutForm'));

        return fetch("/paypal/capture-order", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                orderID: data.orderID,
                name: formData.get("name"),
                address: formData.get("address"),
                city: formData.get("city"),
                barangay: formData.get("barangay"),
                zip: formData.get("zip")
            })
        })
        .then(res => res.json())
        .then(() => {
            window.location.href = "/checkout-success";
        });
    }
}).render("#paypal-button-container");
</script>

</body>
</html>
