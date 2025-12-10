<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        /* MAIN THEME */
        body {
            background-color: #f3efe7; /* ShoeFIT dirty white */
            font-family: "Inter", sans-serif;
        }

        /* PAGE TITLE */
        .cart-title {
            font-size: 38px;
            font-weight: 800;
            color: #1a2a44;
        }

        /* MAIN CART CARD */
        .cart-card {
            background: #ffffff;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.10);
            border: 1px solid #e4dbcb;
        }

        /* PRODUCT IMAGE */
        .product-img {
            width: 95px;
            height: 95px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.2s ease;
        }
        .product-img:hover {
            transform: scale(1.05);
        }

        /* EACH ITEM ROW */
        .cart-item {
            padding-bottom: 20px;
            border-bottom: 1px solid #e0d7c9;
            transition: 0.2s ease;
        }
        .cart-item:hover {
            background: #f0ebe3;
            border-radius: 15px;
            padding: 15px;
        }

        /* REMOVE BUTTON */
        .btn-remove {
            border-radius: 10px;
            padding: 6px 14px;
        }

        /* UPDATE BUTTON */
        .btn-update {
            background: #1a2a44;
            color: white;
            border-radius: 10px;
            padding: 5px 12px;
        }
        .btn-update:hover {
            background: #152236;
        }

        /* CHECKOUT BUTTON */
        .checkout-btn {
            background: #1a2a44;
            border-radius: 12px;
            font-size: 18px;
            padding: 12px 30px;
            color: white;
        }

        .checkout-btn:hover {
            background: #162033;
        }

        /* BACK BUTTON */
        .btn-back {
            background: #e0d8ca;
            border-radius: 10px;
            font-weight: 600;
            color: #1a2a44;
            border: none;
        }
        .btn-back:hover {
            background: #d5cbbc;
        }
footer {
            background-color: #1a2a44;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- BACK BUTTON -->
    <a href="{{ url('/products') }}" class="btn btn-back mb-3">← Continue Shopping</a>

    <!-- TITLE -->
    <h2 class="cart-title mb-4">🛒 Your Cart</h2>

    <!-- IF CART EMPTY -->
    @if($cartItems->isEmpty())
        <div class="alert alert-info text-center py-4" style="border-radius: 20px; font-size: 18px;">
            Your cart is empty.
        </div>

    @else

        <!-- MAIN CART CARD -->
        <div class="cart-card">

            @foreach($cartItems as $item)

            <div class="d-flex align-items-center justify-content-between mb-4 cart-item">

                <div class="d-flex align-items-center">

                    <!-- PRODUCT IMAGE -->
                    <img src="{{ asset('storage/'.$item->product->image) }}" class="product-img">

                    <div class="ms-3">
                        <h5 class="mb-1 fw-bold" style="color:#1a2a44;">
                            {{ $item->product->name }}
                        </h5>

                        <p class="text-muted mb-1" style="font-size: 15px;">
                            ${{ number_format($item->product->price, 2) }}
                        </p>

                        <!-- QUANTITY UPDATE -->
                        <form action="{{ route('cart.update', $item->id) }}"
                              method="POST"
                              class="d-flex align-items-center">
                            @csrf

                            <input type="number"
                                   name="quantity"
                                   value="{{ $item->quantity }}"
                                   min="1"
                                   class="form-control form-control-sm"
                                   style="width:75px; border-radius:10px;">

                            <button class="btn btn-update btn-sm ms-2">
                                Update
                            </button>
                        </form>
                    </div>

                </div>

                <!-- REMOVE BUTTON -->
                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-danger btn-sm btn-remove">
                        Remove
                    </button>
                </form>

            </div>

            @endforeach

            <!-- TOTAL + CHECKOUT -->
            <div class="d-flex justify-content-between mt-4 align-items-center">

                <h3 class="fw-bold text-dark">
                    Total: ${{ number_format($total, 2) }}
                </h3>

                <a href="/checkout" class="btn checkout-btn">
                    Proceed to Checkout →
                </a>

            </div>

        </div>

    @endif

</div>
<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>
</body>
</html>
