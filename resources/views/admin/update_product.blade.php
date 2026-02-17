<!DOCTYPE html>
<html>

<head>
    @include('admin.css')
    <style>
        label {
            font-weight: 600;
            min-width: 400px;
            padding-right: 10px;
        }

        input {
            max-width: 500px;
        }

    </style>
</head>

<body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">

        <!-- Sidebar Navigation-->
        @include('admin.sidebar')
        <!-- Sidebar Navigation end-->

        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">

                    <h1 class="text-white d-flex justify-content-center">Update Products</h1>

                    <div class="mt-3">

                        <form action="{{ url('update_product', $product->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3 d-flex ">
                                <label class="form-label">Product Title</label>
                                <input type="text" class="form-control" name="title" value="{{ $product->title }}"
                                    required>
                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Product Description</label>
                                <input type="text" class="form-control" name="description"
                                    value="{{ $product->description }}" required>
                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Product Price</label>
                                <input type="number" class="form-control" name="price" value="{{ $product->price }}"
                                    required>
                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Product Quantity</label>
                                <input type="number" class="form-control" name="quantity"
                                    value="{{ $product->quantity }}" required>
                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Product Category</label>
                                <select class="form-select " name="category" required>
                                    <option value="{{ $product->category }}" selected>{{ $product->category }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_name }}" {{ $product->category == $category->category_name ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Current Product Image</label>
                                <img src="/products/{{ $product->image }}" alt="Image"
                                    style="width: 100px; height: 100px;">
                                <input type="hidden" name="currentImage" value="{{ $product->image }}">
                            </div>
                            <div class="mb-3 d-flex">
                                <label class="form-label">Change Product Image</label>
                                <input type="file" class="form-control" name="image">
                            </div>

                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-success">Update Product</button>
                        </form>



                    </div>

                </div>
            </div>
            <!-- JavaScript files-->
            <script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
            <script src="{{ asset('admincss/vendor/popper.js/umd/popper.min.js') }}"> </script>
            <script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
            <script src="{{ asset('admincss/vendor/jquery.cookie/jquery.cookie.js') }}"> </script>
            <script src="{{ asset('admincss/vendor/chart.js/Chart.min.js') }}"></script>
            <script src="{{ asset('admincss/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
            <script src="{{ asset('admincss/js/charts-home.js') }}"></script>
            <script src="{{ asset('admincss/js/front.js') }}"></script>
</body>

</html>