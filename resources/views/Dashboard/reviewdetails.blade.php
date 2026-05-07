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
                <h4 class="card-title">Review Details</h4>
                <div class="card-body mt-5">
                                    <div class="chart-area bg1">

                                    <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Review Text</th>
                            <th>Product Name</th>
                            </tr>
                        </thead>
                        <tbody id="body">
                        @foreach($reviews as $r)
                                    <tr>
                                    <td>{{$r->review_message}}</td>
                                    <td>{{$r->user_name}}</td>
                                    <td>{{$r->plant_name}}</td>
                                    </tr>
                        @endforeach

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
            $.get(url,(data)=>{
            
               
                    $("#body").html(JSON.parse(data));
                
            })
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