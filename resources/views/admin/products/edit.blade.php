<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1; /* dirty white */
            font-family: "Inter", sans-serif;
            padding: 40px 0;
        }

        .admin-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border: 1px solid #e8e1d6;
            transition: 0.25s ease;
        }

        .admin-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 26px rgba(0,0,0,0.08);
        }

        .form-label {
            font-weight: 600;
            color: #1a2a44;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #cfc7bb;
        }

        .form-control:focus {
            border-color: #b8a780;
            box-shadow: 0 0 0 0.2rem rgba(216, 201, 166, 0.35);
        }

        .btn-theme {
            background-color: #d8c9a6;
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            color: #1a2a44;
            border-radius: 14px;
            transition: 0.25s;
            width: 180px;
        }

        .btn-theme:hover {
            background-color: #cbb78d;
            color: #1a1a1a;
        }

        .back-btn {
            color: #1a2a44;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 18px;
            display: inline-block;
        }

        .back-btn:hover {
            text-decoration: underline;
        }

        .preview-img {
            border-radius: 12px;
            border: 1px solid #ddd;
            margin-bottom: 12px;
            width: 120px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="col-lg-7 mx-auto">

        <a href="{{ route('admin.products.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>

        <div class="admin-card">

            <h2 class="fw-bold text-center mb-4" style="color:#1a2a44;">
                <i class="fa-solid fa-pen-to-square me-2"></i> Edit Product
            </h2>

            {{-- SUCCESS --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Product Name:</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category:</label>
                    <input type="text" name="category" value="{{ $product->category }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (₱):</label>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock:</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description:</label>
                    <textarea name="description" rows="4" class="form-control" required>{{ $product->description }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Current Image:</label><br>
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="preview-img">
                    @else
                        <p class="text-muted small">No image uploaded.</p>
                    @endif

                    <label class="form-label mt-2">Upload New Image:</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn-theme">
                        <i class="fa-solid fa-save me-2"></i> Update Product
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
