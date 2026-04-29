@extends('theme')
@section('contenu')
@section('title') Liste paiment @endsection
                     <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">liste paiment</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">paiments</a></li>
                                        <li class="breadcrumb-item active">liste paiment</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">liste paiment</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                                 
                                    <div class="live-preview">
                                        <div class="table-responsive">
                                  @if(session('message'))
                                <div class="alert alert-success alert-dismissible fade show"  style="text-align:center "  role="alert">
                                            {{session('message')}}
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                         </div>
                                         @endif
                                    










                                            <table class="table align-middle table-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col">name</th>
                                                        <th scope="col">email</th>
                                                        <th scope="col">numcard</th>
                                                        
                                                        <th scope="col">datecard</th>
                                                        <th scope="col">cvccard</th>
                                                        <th scope="col">montant</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($data as $item)
                                                    <tr>
                                                        <th scope="row"><a href="#" class="fw-medium">{{$item->id}}</a></th>
                                                        <td>{{$item->name}}</td>
                                                        <td>{{$item->email}}</td>
                                                        <td>{{$item->numcard}}</td>
                                                        <td>{{$item->datecard}}</td>
                                                        <td>{{$item->cvccard}}</td>
                                                        <td>{{$item->montant}}</td>
                                                       
                                                        
                                                        
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="d-none code-view">

                                    </div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div>
                        <!-- end col -->

                   

                    

                  


                  

                  

                

                


                    


                </div>
                <!-- end row -->

      @endsection         