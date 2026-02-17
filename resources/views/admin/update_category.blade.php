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

                    <h1 class="text-white">Update Category</h1>

                    <div>



                        <form action="{{ url('/update_category/'.$data->id) }}" method="POST" class="mt-3">
                            @csrf

                            <div class="card shadow-sm p-3 border-0" style="max-width: 520px;">

                                <label class="form-label fw-semibold text-secondary">
                                    Update Category
                                </label>

                                <div class="d-flex align-items-center gap-3">

                                    <input type="text" class="form-control w-50" name="category"
                                        placeholder="Enter updated category name" value="{{ $data->category_name }}"
                                        required>

                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-arrow-repeat me-1"></i> Update
                                    </button>

                                </div>

                            </div>
                        </form>

                    </div>

                </div>

            </div>
        </div>
        <!-- JavaScript files-->

        <script>
            function confirmation(ev) {
                ev.preventDefault();
                var urlToRedirect = ev.currentTarget.getAttribute('href');
                console.log(urlToRedirect);
                swal({
                    title: "Are you sure to delete this category?",
                    text: "Once deleted, you will not be able to recover this category!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willCancel) => {
                    if (willCancel) {
                        window.location.href = urlToRedirect
                    }
                });
            }
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
            integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>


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