@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")
@include('sweetalert::alert')

@if(Session::has("success_Message"))
<div class="alert alert-success">
    <p class="text-success">{{@session::get("success_Message")}}</div>
</div>
@endif
<div class="page-wrapper">
<div class="row">



    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Update Products</h4>
                <form action="/PlantsUpdatePost/{{$PlantUpdate->id}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control" value="{{$PlantUpdate->PlantName}}" placeholder="Plant Name" name="plantnameinpup">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control" value="{{$PlantUpdate->PlantPrice}}" placeholder="Plant Price" name="plantpriceinpup">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control" value="{{$PlantUpdate->PlantDescription}}" placeholder="Plant Descrription" name="plantdescinpup">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
            <select class="form-control"   required name="plantfeatinpup" style="color: rgb(180, 180, 180)">
            <option selected disabled style="color: rgb(63, 63, 63)" value="{{$PlantUpdate->PlantFeatured}}">Select Status..</option>
          
          <option value="Featured"   style="color: rgb(63, 63, 63)">Featured</option>
          <option value="Non-Featured"  style="color: rgb(63, 63, 63)">Non Featured</option>
            </select>
                </div>
                                </div>
                        </div>
                    <div class="form-actions">
                        <div class="text-end">
                            <button type="submit" class="btn btn-info">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>


@endsection