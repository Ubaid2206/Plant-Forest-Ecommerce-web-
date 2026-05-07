@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")



<div class="page-wrapper">
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Accessories Details</h4>
                <div class="card-body mt-5">
                                    <div class="chart-area bg1">

                                    <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Accessory Name</th>
                            <th>Accessory Price</th>
                            <th>Accessory Description</th>
                            <th>Accessory Featured</th>
                            <th>Accessory Image</th>
                            <th>Action</th>
                            <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                    @if(count($AccItem) > 0)
                        @foreach($AccItem as $at)
                                    <tr>
                                    <td>{{$at->acessories_name}}</td>
                                    <td>{{$at->acessories_price}}</td>
                                    <td>{{$at->acessories_description}}</td>
                                    <td>{{$at->acessories_featured}}</td>
                                    <td>
@if ($at->acessories_img)
            <img src="{{ asset('upload/' . $at->acessories_img) }}" alt="Plant Image" width="100">
        @else
            No Image
        @endif
</td>
<td><center><a href="/adelete/{{$at->id}}" onclick="confirmation(event)" class="btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
<td><center><a href="Accessoriesedit/{{$at->id}}" class="update a1 btn btn-primary"  ><i class="fa-regular fa-pen-to-square"></i >&nbsp;Update</a></center></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <td colspan="7">

                                    <p class='text-danger'>Data does not found</p>
                                </td>
                            </tr>
                            @endif
                            
                        </tbody>
                        </table>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

</div>

<script>
  function confirmation(ev){
        ev.preventDefault();

        var urlToRedirect=ev.currentTarget.getAttribute('href');
        console.log(urlToRedirect)

        swal({
            title: "Are you sure to delete this ?", 
            text:"You Wan't to be able to revert this delete",
            icon: "warning",
            button: true,
            dangerMode:true,
        })
        .then((willCancel)=>
        {
            if(willCancel){
                window.location.href=urlToRedirect;
            }
        })
       
    }  
</script>


@endsection