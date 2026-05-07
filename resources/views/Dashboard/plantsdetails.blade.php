@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")
@include('sweetalert::alert')

<div class="page-wrapper">
<div class="row">

<div class="row">
        <div class="col-md-12">
            
                <input id="search" type="text" placeholder="Enter Plant Name TO search" class="form-control">
            
        </div>

    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Plants Details</h4>
                <div class="card-body mt-5">
                                    <div class="chart-area bg1">

                                    <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Plant Name</th>
                            <th>Plant Price</th>
                            <th>Plant Description</th>
                            <th>Plant Featured</th>
                            <th>Plant Image</th>
                            <th>Category Plant </th>
                            <th>Action</th>
                            <th>Action</th>

                            </tr>
                        </thead>
                        <tbody id="body">
                            @if(count($Plant) > 0)
                        @foreach($Plant as $p)
                                    <tr>
                                    <td>{{$p->PlantName}}</td>
                                    <td>{{$p->PlantPrice}}</td>
                                    <td>{{$p->PlantDescription}}</td>
                                    <td>{{$p->PlantFeatured}}</td>
                                    <td>
@if ($p->PlantImage)
            <img src="{{ asset('upload/' . $p->PlantImage) }}" alt="Plant Image" width="100">
        @else
            No Image
        @endif
</td>
<td>
    {{$p->category}}
</td>
<td><center><a href="/pdelete/{{$p->id}}" onclick="confirmation(event)" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
<td><center><a href="/Plantedit/{{$p->id}}" class="update a1 btn btn-primary"  ><i class="fa-regular fa-pen-to-square"></i >&nbsp;Update</a></center></td>
                                    </tr>
                                    @endforeach
                            @else
                            <tr>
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
    $(document).ready(function(){
                

        $('#search').keyup(function(){

            $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

            var search = $("#search").val();
            
           var url = "/getdata/"+search;
           if(search != "")
           [
                $.get(url,(data)=>{
            
            
            $("#body").html(JSON.parse(data));
            
        })
    
    ]
    else
    {
        url = "/getdata"
          $.get(url,(data)=>{
            
            
                            
                            $("#body").html(JSON.parse(data));
                            
            
        })
    }
        })
    });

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