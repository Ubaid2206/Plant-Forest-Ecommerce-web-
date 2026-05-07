@extends("Layouts.layout")
@section("title")
Review
@endsection
@section("content")

<main>

    <div class="page-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Accessories</h4>
                        <form action="/AddReview/{{$id}}" method="POST" enctype="multipart/form-data">
                            @csrf                                
                               <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Review Message" name="ReviewMsg">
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

</main>