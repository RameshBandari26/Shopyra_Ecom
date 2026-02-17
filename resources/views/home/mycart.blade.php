<!DOCTYPE html>
<html>

<head>
    @include('home.css')
</head>

<body>
    <div class="hero_area">
        <!-- header section strats -->
        @include('home.header')
        <!-- end header section -->
    </div>
    <div class="container my-5">
        <h2 class="mb-4 d-flex justify-content-center align-items-center">My Cart</h2>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product Title</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart as $item)
                    <tr>
                        <td>{{ $item->product->title }}</td>
                        <td>${{ $item->product->price }}</td>
                        <td><img src="/products/{{ $item->product->image }}" width="100" height="100"></td>
                        <td><a href="{{ url('remove_from_cart', $item->id) }}" class="btn btn-danger">Remove</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>





    <!-- info section -->
    @include('home.footer')

</body>

</html>