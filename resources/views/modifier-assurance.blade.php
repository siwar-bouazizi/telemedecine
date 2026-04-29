@extends('theme')
@section('contenu')
@section('title') Modifier{{$data->name}} @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> modifier assurance</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"> assurances</a></li>
                                        <li class="breadcrumb-item active"> modifier assurance</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1"> modifier assurance</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                
                                    <div class="live-preview">
                                        <form action="/modifAssurance" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label"> Name</label>
                                                        <input type="text" class="form-control" placeholder="name" id="firstNameinput" name="name" value="{{$data->name}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">numero_police</label>
                                                        <input type="string" class="form-control" placeholder="numero_police" id="lastNameinput" name="numero_police" value="{{$data->numero_police}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">taux_remboursement</label>
                                                        <input type="double" class="form-control" placeholder="taux_remboursement" id="compnayNameinput" name="taux_remboursement" value="{{$data->taux_remboursement}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">plafond_annuel</label>
                                                        <input type="double" class="form-control" placeholder="plafond_annuel" id="compnayNameinput" name="plafond_annuel" value="{{$data->plafond_annuel}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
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
                                                <div class="col-lg-12">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-primary">modifier</button>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </form>
                                    </div>
                                    <div class="d-none code-view">
                                        <pre class="language-markup" style="height: 375px;">

                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-xxl-2"></div>

                        
                    </div>
                    <!--end row-->
@endsection
                   

                    

                   

                    

                    
