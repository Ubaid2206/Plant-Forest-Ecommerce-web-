@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")
@include('sweetalert::alert')

<div class="page-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Category</h4>
                    <form action="/AddCategory" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-body mt-5">

                            
                            
                           <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control" placeholder="Plant Category" name="categoryname">
                                </div>
                            </div>
                           </div>
                               
                            
                        <div class="form-actions">
                            <div class="text-end mt-5 ">
                                <button type="submit" class="btn btn-info">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>





@endsection