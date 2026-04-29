@extends('theme')
@section('contenu')
@section('title') Liste admin @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">liste admin</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">admins</a></li>
                                        <li class="breadcrumb-item active">Liste admin</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1">Liste admin</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                                 
                                    <div class="live-preview">
                                        <div class="table-responsive">
                                  @if(session('message'))
                                <div class="alert alert-success alert-dismissible fade show"  style="text-align:center "  role="alert">
                                <strong>{{ session('message') }}</strong> 
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                         </div>
                                         @endif
                                        










                                            <table class="table align-middle table-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col">name</th>
                                                        <th scope="col">email</th>
                                                        <th scope="col">password </th>
                                                        <th scope="col">action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($data as $item)
                                                    <tr>
                                                        <th scope="row"><a href="#" class="fw-medium">{{ $loop->iteration }}</a></th>
                                                         <td class="d-flex align-items-center">

                                                         

    @php
        $nom = strtolower($item->name);
    @endphp

    @if(str_contains($nom, 'siwar') || str_contains($nom, 'fatma') || str_contains($nom, 'amal'))
        <!-- 👩 fille -->
        <img src="{{ asset('assets/images/users/avatar-4.jpg') }}" 
             class="rounded-circle me-2" 
             width="35" height="35">
    @else
        <!-- 👦 garçon -->
        <img src="{{ asset('assets/images/users/avatar-3.jpg') }}" 
             class="rounded-circle me-2" 
             width="35" height="35">
    @endif

    {{$item->name}}

</td>

                                                        </td>
                                                        <td>{{$item->email}}1</td>
                                                        <td>*****</td>
                                                        <td>   <a href="/modifier-admin/{{$item->id}}" class="btn btn-primary">   <i class="bx bx-edit-alt"></i> Modifier</a>
                                                        <a href="/suppAdmin/{{$item->id}}" class="btn btn-danger"> <i class="bx bx-trash"></i> Supprimer</a>
                                                        </td>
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