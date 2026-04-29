@extends('theme')

@section('contenu')
@section('title') Modifier {{$data->name}} @endsection
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Modifier spécialité</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);">Spécialités</a>
                        </li>
                        <li class="breadcrumb-item active">Modifier spécialité</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xxl-2"></div>

        <div class="col-xxl-8">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Modifier spécialité</h4>
                    <div class="flex-shrink-0"></div>
                </div>
                <!-- end card header -->

                <div class="card-body">
                    <div class="live-preview">
                        <form action="/modifSpecialite" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nom</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="name"
                                            name="name"
                                            placeholder="Nom"
                                            value="{{ $data->name }}"
                                        >
                                    </div>
                                </div>
                                <!-- end col -->

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="description"
                                            name="description"
                                            placeholder="Description"
                                            value="{{ $data->description }}"
                                        >
                                    </div>
                                </div>
                                <!-- end col -->
                                  <!--end col-->
                                    <div class="col-md-12">
                                            <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">email</label>
                                                         <input type="email" class="form-control" placeholder="Email" id="lastNameinput"
                                                        name="email">
                                                       </div>
                                                        </div>
                                                <!--end col-->
                                               <div class="col-md-12">
                                                  <div class="mb-3">
                                                     <label for="passwordInput" class="form-label">Password</label>
                                                   <input type="password" class="form-control" placeholder="Password"
                                                         id="passwordInput" name="password" required minlength="8"
                                                        pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$"
                                                      title="Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.">
                                                     </div>
                                                   </div>

                                                       <div class="col-lg-12">
                                                       <div class="text-end">
                                                             <button type="submit" class="btn btn-primary">  Modifier  </button>
                                           
                                        
                                                  </div>
                                               </div>
                                         <!-- end col -->
                                         </div>
                                          <!-- end row -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end col -->

        <div class="col-xxl-2"></div>
    </div>
    <!-- end row -->

@endsection
