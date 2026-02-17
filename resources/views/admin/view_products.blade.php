


<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>
        td{
            color: white!important;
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

            <div class="search_bar d-flex justify-content-end mb-3">
              <form action="{{ url('search_product') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search products..." >
                <button type="submit" class="btn btn-primary"><i
                            class="icon-magnifying-glass-browser"></i></button>
              </form>
            </div>

            <h1 class="text-white d-flex justify-content-center">View Products</h1>
            
            <div class="mt-3">

            

            <table class="table table-bordered">
                <thead>
                    <tr class="bg-secondary text-white border text-center">
                        <th class="border">Image</th>
                        <th class="border">Product Title</th>
                        <th class="border">Product Description</th>
                        <th class="border">Product Price</th>
                        <th class="border">Product Quantity</th>
                        <th class="border">Product Category</th>
                        <th class="border">Edit</th>
                        <th class="border"> Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                    <tr class="text-center ">
                        <td class="border border-white"><img src="/products/{{ $product->image }}" alt="Image" style="width: 100px; height: 100px;"></td>
                        <td class="border border-white">{{ $product->title }}</td>
                        <td class="border border-white">{!! Str::limit($product->description, 50 )!!}</td>
                        <td class="border border-white">{{ $product->price }}</td>
                        <td class="border border-white">{{ $product->quantity }}</td>
                        <td class="border border-white">{{ $product->category }}</td>
                        <td class="border border-white"><a class="btn btn-success" href="{{ url('edit_product', $product->id) }}">Edit</a></td>
                        <td class="border border-white" >
                            <a class="btn btn-danger" onclick="confirmation(event)" href="{{ url('delete_product', $product->id) }}">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            {{ $products->links() }}
          </div>
       
      </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html>