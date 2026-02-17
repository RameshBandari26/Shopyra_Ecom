<section class="shop_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Latest Products
        </h2>
      </div>
      <div class="row">

        @foreach ($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{ url('product_details', $product->id) }}" >
              <div class="img-box">
                <img src="products/{{ $product->image }}" alt="">
              </div>
              <div class="detail-box p-1 pl-3">
                <h6>
                  {{ $product->title }}
                </h6>
                <h6>
                  Price
                  <span>
                    ${{ $product->price }}
                  </span>
                </h6>
              </div>
              <div class="d-flex justify-content-around ">
                <div>

                  <a href="{{ url('product_details', $product->id) }}" class="btn btn-primary text-white">
                    Details
                  </a>
                </div><div>

                  <a href="{{ url('add_to_cart', $product->id) }}" class="btn btn-success text-white">
                    Add to Cart
                  </a>
                </div>
              </div>
              
              {{-- <div class="new">
                <span>
                  New
                </span>
              </div> --}}
            </a>
          </div>
        </div>
        @endforeach

        
      </div>
      <div class="btn-box">
        <a href="">
          View All Products
        </a>
      </div>
    </div>
  </section>