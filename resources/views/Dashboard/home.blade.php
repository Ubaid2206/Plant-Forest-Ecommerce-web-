@extends("Layouts.dashlayout")
@section("title")
Dashboard
@endsection
@section("content")
<!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <h3 class="page-title text-truncate text-dark font-weight-medium mb-1 text-capitalize">Good Morning {{Auth::user()->name}}!</h3>
                        <div class="d-flex align-items-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb m-0 p-0">
                                    <li class="breadcrumb-item"><a href="/">Dashboard</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 col-lg-3">
                            <div class="card border-end">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="d-inline-flex align-items-center">
                                                <h2 class="text-dark mb-1 font-weight-medium">
                                                    @php $user = \App\Models\User::all();@endphp
                                                    {{count($user)}}
                                                </h2>
                                                
                                            </div>
                                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">New Clients
                                            </h6>
                                        </div>
                                        <div class="ms-auto mt-md-3 mt-lg-0">
                                            <span class="opacity-7 text-muted"><i data-feather="user-plus"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card border-end ">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium"><sup
                                                    class="set-doller"></sup>
                                                @php
    $totalSales = \App\Models\order::join('plants', 'orders.Fk_palnt', '=', 'plants.id')
        ->where('orders.status','=', 1)
        ->sum(\DB::raw('orders.quantity * plants.PlantPrice'));
@endphp

 ${{ $totalSales }}
                                                
                                                </h2>
                                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Earnings of
                                                Month
                                            </h6>
                                        </div>
                                        <div class="ms-auto mt-md-3 mt-lg-0">
                                            <span class="opacity-7 text-muted"><i data-feather="dollar-sign"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card border-end ">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="d-inline-flex align-items-center">
                                                <h2 class="text-dark mb-1 font-weight-medium">@php $ass = \App\Models\Accessory::all();@endphp
                                                    {{count($ass)}}</h2>
                                                
                                            </div>
                                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Accessories
                                            </h6>
                                        </div>
                                        <div class="ms-auto mt-md-3 mt-lg-0">
                                            <span class="opacity-7 text-muted"><i data-feather="file-plus"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="card ">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <h2 class="text-dark mb-1 font-weight-medium">@php $Plants = \App\Models\Plants::all();@endphp
                                                    {{count($Plants)}}</h2>
                                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Plants</h6>
                                        </div>
                                        <div class="ms-auto mt-md-3 mt-lg-0">
                                            <span class="opacity-7 text-muted"><i data-feather="globe"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-5 align-self-center">
                        <div class="customize-input float-end">
                            <select class="custom-select custom-select-set form-control bg-white border-0 custom-shadow custom-radius">
                                <option selected>{{now()->format('d-m-Y')}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Orders Details</h4>
                                    <div class="card-body mt-5">
                                                        <div class="chart-area bg1">
                    
                                                        <div class="table-responsive">
                                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Phone</th>
                                                <th>quantity</th>
                                                <th>Country</th>
                                                <th>Address</th>
                                                <th>Email</th>
                                                <th>Current status</th>
                                                <th>Update Status</th>
                                                
                    
                                                </tr>
                                            </thead>
                                            <tbody id="body">
                                                
                                            @foreach($order as $o)


                                            
                                                        <tr>
                                                        <td>{{Auth::user()->name}}</td>
                                                        <td>{{$o->PlantPrice}}</td>
                                                        <td>{{$o->Phone}}</td>
                                                        <td>{{$o->quantity}}</td>
                                                        <td>{{$o->Country}}</td>
                                                        <td>{{$o->Street_Address}}</td>
                                                        <td>{{$o->Email_address}}</td>
                                                        <td>
                                                            @if($o->status == 2)
                                                                <p class="text-primary">Pending</p>
                                                            @else 
                                                                <p class="text-success">Completed</p>
                                                            @endif
                                                        </td>
                                                        <td class="d-flex">
                                                            <a href="/statusupdate/1/{{$o->id}}" class="text-success mx-2">Completed</a>
                                                            <a href="/statusupdate/2/{{$o->id}}" class="text-primary">Pending</a>
                                                        </td>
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
                </div>
            </div>

            
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
@endsection