@extends('theme')
@section('contenu')
@section('title') Modifier {{$data->medicaments}} @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> modifier prescription</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">  prescriptions</a></li>
                                        <li class="breadcrumb-item active"> modifier prescription</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1"> modifier prescription</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                
                                    <div class="live-preview">
                                        <form action="/modifPrescription" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label"> medicaments</label>
                                                        <input type="text" class="form-control" placeholder="medicaments" id="firstNameinput" name="medicaments" value="{{$data->medicaments}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">dossage</label>
                                                        <input type="text" class="form-control" placeholder="dossage" id="lastNameinput" name="dossage" value="{{$data->dossage}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">duree_traitement</label>
                                                        <input type="text" class="form-control" placeholder="duree_traitement" id="compnayNameinput" name="duree_traitement" value="{{$data->duree_traitement}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">instructions</label>
                                                        <input type="text" class="form-control" placeholder="instructions" id="compnayNameinput" name="instructions" value="{{$data->instructions}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                 <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">date</label>
                                                        <input type="date" class="form-control" placeholder="date" id="compnayNameinput" name="date" value="{{$data->date}}">
                                                    </div>
                                                </div>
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
                                                                 <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nom</label>
                                                     <input type="text" class="form-control" placeholder="Nom" name="name" required>
                                                    </div>
                                                </div>
                                                
                                                
                                                
                                                
                                                <!--end col-->
                                                <div class="col-lg-12">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-primary">modifier </button>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </form>
                                    </div>
                                    <div class="d-none code-view">
      
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-xxl-2"></div>

                        
                    </div>
                    <!--end row-->
@endsection
                   

                    

                   

                    

                    
