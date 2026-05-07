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
                    <h4 class="card-title">Add Plants</h4>
                    <form action="/plantsadd" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Plant Name" name="plantnameinp">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Plant Price" name="plantpriceinp">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Plant Descrription" name="plantdescinp">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                <select class="form-control"  required name="plantfeatinp" style="color: rgb(180, 180, 180)">
                <option selected disabled value=""  style="color: rgb(63, 63, 63)">Select Status..</option>
              
              <option value="True"  style="color: rgb(63, 63, 63)">Featured</option>
              <option value="False" style="color: rgb(63, 63, 63)">Not Featured</option>
                </select>
                    </div>
                                    </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <input type="file" class="form-control" placeholder="Plant Image" name="plantimageinp">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                <select class="form-control" id="Categorydropdoen"  required name="plantcategoryinp" style="color: rgb(180, 180, 180)">
                <option selected disabled value=""  style="color: rgb(63, 63, 63)">Select Category</option>
              
              <option value=""  style="color: rgb(63, 63, 63)"></option>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
    var url = "/GetCategory";
    $.get(url,(data)=>{
        var categories = JSON.parse(data);
        
        var options = ``;
        options +=`<option selected disabled value=""  style="color: rgb(63, 63, 63)">Select Category</option>`;
        for (const category of categories) {
            options += `
                <option   value="${category.id}"  style="color: rgb(63, 63, 63)">${category.category}</option>
            `;
        }
        $("#Categorydropdoen").html(options);



    })

</script>
@endsection


