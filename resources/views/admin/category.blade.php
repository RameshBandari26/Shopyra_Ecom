<!DOCTYPE html>
<html>

<head>
  @include('admin.css')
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

          <h1 class="text-white">Add Categories</h1>

          <div>



            <form action="add_category" method="POST">
              @csrf
              <div class="mb-3 flex">
                <label for="exampleInputEmail1" class="form-label">Category Name</label>
                <input type="text" class="form-control" name="category" placeholder="Write category name">
              </div>
              <button type="submit" class="btn btn-primary">Add Category</button>
            </form>
          </div>
          <div class="mt-4 flex">
            <table class="table table-bordered">
              <thead>
                <tr class="bg-secondary text-white border text-center">
                  <th class="border">Category Name</th>
                  <th class="border">Edit</th>
                  <th class="border"> Delete</th>
                </tr>
              </thead>
              <tbody>
              <tbody>
                @foreach ($data as $value)
                  <tr class="text-center text-white">
                    <td class="border border-white">{{ $value->category_name }}</td>
                    <td class="border border-white">
                      <a class="btn btn-success" href="{{ url('edit_category', $value->id) }}">Edit</a>
                    </td>
                    <td class="border border-white">
                      <a class="btn btn-danger" onclick="confirmation(event)"
                        href="{{ url('delete_category', $value->id) }}">Delete</a>
                    </td>
                  </tr>
                @endforeach
              </tbody>

              </tbody>
          </div>
        </div>

      </div>
    </div>
    <!-- JavaScript files-->

    @include('admin.js')
</body>

</html>