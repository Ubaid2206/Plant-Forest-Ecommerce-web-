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
                    <h4 class="card-title">Add Accessories</h4>
                    <form action="/AddAccess" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-body mt-5">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Item Name" name="ItemName">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Item Price" name="ItemPrice">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Item Descrription" name="ItemDecs">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                <select class="form-control"  required name="ItemFeatuered" style="color: rgb(180, 180, 180)">
                <option selected disabled value=""  style="color: rgb(63, 63, 63)">Select Status..</option>
              
              <option value="True"  style="color: rgb(63, 63, 63)">Featured</option>
              <option value="False" style="color: rgb(63, 63, 63)">Non Featured</option>
                </select>
                    </div>
                                    </div>
                            </div>
                            
                            
                           <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <input type="file" class="form-control" placeholder="Plant Image" name="ItemImage">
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