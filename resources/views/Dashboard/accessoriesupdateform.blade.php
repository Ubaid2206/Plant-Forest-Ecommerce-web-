@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@include('sweetalert::alert')
@section("content")


<div class="page-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Update Accessory</h4>
                    <form action="/AccessoriesUpdatePost/{{$AccessUpdate->id}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-body mt-5">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" value="{{$AccessUpdate->acessories_name}}" placeholder="Item Name" name="ItemNameup">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" value="{{$AccessUpdate->acessories_price}}" placeholder="Item Price" name="ItemPriceup">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" value="{{$AccessUpdate->acessories_description}}" placeholder="Item Descrription" name="ItemDecsup">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                <select class="form-control"  required name="ItemFeatueredup" style="color: rgb(180, 180, 180)">
                <option selected disabled value=""  style="color: rgb(63, 63, 63)">Select Status..</option>
              
              <option value="Featured" style="color: rgb(63, 63, 63)">Featured</option>
              <option value="Non-Featured" style="color: rgb(63, 63, 63)">Non-Featured</option>
                </select>
                    </div>
                                    </div>
                            </div>
                            
                               
                            
                        <div class="form-actions">
                            <div class="text-center mt-5 ">
                                <button type="submit" class="btn btn-info">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>




@endsection