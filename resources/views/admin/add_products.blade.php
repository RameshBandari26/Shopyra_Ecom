


<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        label {
            font-weight: 600;
           
            color: white!important;
            min-width: 400px;
            padding-right: 10px;
        }
        input{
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

            <h1 class="text-white d-flex justify-content-center">Add Products</h1>
            
            <div class="mt-3">

            

            <form action="{{ url('upload_product') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3 d-flex ">
                    <label class="form-label">Product Title</label>
                    <input type="text" class="form-control" name="title" placeholder="Write product name" required>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Product Description</label>
                    <input type="text" class="form-control" name="description" placeholder="Write product description" required>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Product Price</label>
                    <input type="number" class="form-control" name="price" placeholder="Write product price" required>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Product Quantity</label>
                    <input type="number" class="form-control" name="quantity" placeholder="Write product quantity" required>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Product Category</label>
                    <select class="form-select" name="category" required>
                        <option value="" selected disabled>Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 d-flex">
                    <label class="form-label">Product Image</label>
                    <input type="file" class="form-control" name="image" required>
                </div>
                <button type="submit" class="btn btn-success">Add Product</button>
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