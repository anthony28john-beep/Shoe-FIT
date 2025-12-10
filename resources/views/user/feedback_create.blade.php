<!DOCTYPE html>
<html>
<head>
    <title>Leave Feedback</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { background: #f7f7f7; padding: 20px; width: 500px; margin: auto; border-radius: 6px; }
        textarea { width: 100%; height: 120px; margin-top: 10px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Leave Feedback</h2>

    <p><strong>Order:</strong> {{ $order->order_number }}</p>

    <form action="/feedback/store" method="POST">
        @csrf

        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="order_item_id" value="{{ $orderItem->id }}">
        <input type="hidden" name="product_id" value="{{ $orderItem->product_id }}">
        

        <label>Rating (1–5):</label>
        <select name="rating" required>
            <option value="">Select rating</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
        </select>

        <label>Feedback</label>
        <textarea name="comment" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>
</div>

</body>
</html>
