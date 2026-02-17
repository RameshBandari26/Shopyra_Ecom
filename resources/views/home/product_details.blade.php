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
  <!-- end hero area -->

  <!-- product section -->

    <section class="product_section layout_padding">
        <div class="container">
        <div class="heading_container heading_center p-4">
            <h2>
            Product Details
            </h2>
        </div>
        <div class="row">
            <div class="col-md-6">
            <div class="img-box">
                <img src="/products/{{ $product->image }}" alt="{{ $product->title }}">
            </div>
            </div>
            <div class="col-md-6">
            <div class="detail-box">
                <h5>
                {{ $product->title }}
                </h5>
                <h6>
                Price
                <span>
                    ${{ $product->price }}
                </span>
                </h6>
                <h6>
                Available Quantity
                <span>
                    {{ $product->quantity }}
                </span>
                </h6>
                <p>
                {{ $product->description }}
                </p>
                <a href="{{ url('add_to_cart', $product->id) }}" class="btn btn-success">
                Add to Cart
                </a>
            </div>
            </div>
        </div>
        </div>
    </section>

  <!-- end product section -->



   

  <!-- info section -->
@include('home.footer')

</body>

</html>