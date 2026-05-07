@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")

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
                <h4 class="card-title">Contact Details</h4>
                <div class="card-body mt-5">
                                    <div class="chart-area bg1">

                                    <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>User Name</th>
                            <th>User Email</th>
                            <th>User Phone Number</th>
                            <th>User Subject</th>
                            <th>User Message</th>
                            <th>Action</th>

                            </tr>
                        </thead>
                        <tbody id="body">
                        @if(count($contact) > 0)
                        @foreach($contact as $c)
                                    <tr>
                                    <td>{{$c->contactname}}</td>
                                    <td>{{$c->contactemail}}</td>
                                    <td>{{$c->contactphone}}</td>
                                    <td>{{$c->contactsubject}}</td>
                                    <td>{{$c->contactmessage}}</td>
                                    <td><center><a href="/cdelete/{{$c->id}}" onclick="confirmation(event)" class="a btn btn-danger "><i class="fa-solid  fa-trash-can"></i>&nbsp;Delete</center></td>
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
    $(document).ready(function(){
                

        $('#search').keyup(function(){

            $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

            var search = $("#search").val();
            
           var url = "/getdatacontact/"+search;
           
           if(search != "")
           {

               $.get(url,(data)=>{
                   
                   
                   $("#body").html(JSON.parse(data));
                   
                })
            }
            else
            {
                url = "/getdatacontact";
                $.get(url,(data)=>{
                    
                    
                    $("#body").html(JSON.parse(data));
                    
                 })

            }
        })
    })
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