@extends('theme')
@section('contenu')
@section('title') Ajouter medecin @endsection
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">ajouter medecin</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="javascript: void(0);"> medecins</a>
                    </li>
                    <li class="breadcrumb-item active">ajouter medecin</li>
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
                <h4 class="card-title mb-0 flex-grow-1">ajouter medecin</h4>
                <div class="flex-shrink-0"></div>
            </div>
            <!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <form action="/addMedecin" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="firstNameinput" class="form-label">Name</label>
                                    <input type="text" class="form-control" placeholder="name" id="firstNameinput" name="name">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="lastNameinput" class="form-label">numero_ordre</label>
                                    <input type="string" class="form-control" placeholder="numero_ordre" id="lastNameinput" name="numero_ordre">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput1" class="form-label">biographie</label>
                                    <input type="text" class="form-control" placeholder="biographie" id="compnayNameinput1" name="biographie">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput2" class="form-label">disponibilite</label>
                                    <input type="text" class="form-control" placeholder="disponibilite" id="compnayNameinput2" name="disponibilite">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput3" class="form-label">tarif_consultation</label>
                                    <input type="double" class="form-control" placeholder="tarif_consultation" id="compnayNameinput3" name="tarif_consultation">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput4" class="form-label">experience_annee</label>
                                    <input type="integer" class="form-control" placeholder="experience_annee" id="compnayNameinput4" name="experience_annee">
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="compnayNameinput5" class="form-label">note_moyenne</label>
                                    <input type="double" class="form-control" placeholder="note_moyenne" id="compnayNameinput5" name="note_moyenne">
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
                           
   

                            <div class="col-lg-12">
                                <div class="text-end mt-3 pb-5">
                                    <button type="submit" class="btn btn-primary shadow-sm" style="min-width: 150px;">
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                    </form>
                </div>

                <div class="d-none code-view">
                </div>
            </div>
        </div>
    </div>
    <!-- end col -->

    <div class="col-xxl-2"></div>
</div>
<!--end row-->
@endsection