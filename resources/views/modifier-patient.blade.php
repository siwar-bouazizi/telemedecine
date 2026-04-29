@extends('theme')
@section('contenu')
@section('title') Modifier {{$data->name}} @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> modifier patient</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Admins</a></li>
                                        <li class="breadcrumb-item active"> modifier patient</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1"> modifier patient</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                
                                    <div class="live-preview">
                                        <form action="/modifPatient" method="POST">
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
                                                        <label for="lastNameinput" class="form-label">date_naissance</label>
                                                        <input type="date" class="form-control" placeholder="date_naissance" id="lastNameinput" name="date_naissance" value="{{$data->date_naissance}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">adresse</label>
                                                        <input type="adresse" class="form-control" placeholder="adresse" id="compnayNameinput" name="adresse" value="{{$data->adresse}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">sexe</label>
                                                        <input type="string" class="form-control" placeholder="sexe" id="compnayNameinput" name="sexe" value="{{$data->sexe}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">groupe_sanguin</label>
                                                        <input type="string" class="form-control" placeholder="groupe_sanguin" id="compnayNameinput" name="groupe_sanguin" value="{{$data->groupe_sanguin}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">poids</label>
                                                        <input type="double" class="form-control" placeholder="poids" id="compnayNameinput" name="poids"  value="{{$data->poids}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">taille</label>
                                                        <input type="double" class="form-control" placeholder="taille" id="compnayNameinput" name="taille" value="{{$data->taille}}">
                                                    </div>
                                                </div>
                                             <!--end col-->
                                             <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">contact_urgence</label>
                                                        <input type="string" class="form-control" placeholder="contact_urgence" id="compnayNameinput" name="contact_urgence" value="{{$data->contact_urgence}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">numero_securite_sociale</label>
                                                        <input type="string" class="form-control" placeholder="numero_securite_sociale" id="compnayNameinput" name="numero_securite_sociale" value="{{$data->numero_securite_sociale}}">
                                                    </div>
                                               </div>
                                                <!--end col-->
                                                 <div class="col-md-12">
                                                         <div class="mb-3">
                                                        <label class="form-label">Email</label>
                                                       <input type="email" class="form-control" placeholder="Entrer email" name="email" required>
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
     
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-xxl-2"></div>

                        
                    </div>
                    <!--end row-->
@endsection
                   

                    

                   

                    

                    

               