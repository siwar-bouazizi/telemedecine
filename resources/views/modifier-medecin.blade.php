@extends('theme')
@section('contenu')
@section('title') Modifier {{$data->name}} @endsection
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Modifier medecin</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="javascript: void(0);">Medecins</a>
                    </li>
                    <li class="breadcrumb-item active">Modifier medecin</li>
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
                <h4 class="card-title mb-0 flex-grow-1">Modifier medecin</h4>
                <div class="flex-shrink-0"></div>
            </div>
            <!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <form action="/modifMedecin" method="POST">
                        @csrf

                        <input type="hidden" name="id" value="{{ $data->id }}">

                        <div class="row">

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="nameInput" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="nameInput" name="name"placeholder="name"  value="{{ $data->name }}">
                                
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="numeroOrdreInput" class="form-label">Numero ordre</label>
                                    <input type="text"class="form-control" id="numeroOrdreInput"
                                           id="numeroOrdreInput"name="numero_ordre"placeholder="numero_ordre" value="{{ $data->numero_ordre }}">
                                           
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="biographieInput" class="form-label">Biographie</label>
                                    <input type="text" class="form-control" id="biographieInput" name="biographie"placeholder="biographie"value="{{ $data->biographie }}">
                                         
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="disponibiliteInput" class="form-label">Disponibilite</label>
                                    <input type="text" class="form-control" id="disponibiliteInput" name="disponibilite"placeholder="disponibilite"  value="{{ $data->disponibilite }}">
                                          
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="tarifInput" class="form-label">Tarif consultation</label>
                                    <input type="number" step="0.01" class="form-control"id="tarifInput" name="tarif_consultation"placeholder="tarif_consultation"value="{{ $data->tarif_consultation }}">
                                           
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="experienceInput" class="form-label">Experience annee</label>
                                    <input type="number" class="form-control" id="experienceInput"  name="experience_annee" placeholder="experience_annee"  value="{{ $data->experience_annee }}">
                                          
                                </div>
                            </div>
                            <!-- end col -->

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="noteInput" class="form-label">Note moyenne</label>
                                    <input type="number" step="0.01"class="form-control"id="noteInput"name="note_moyenne" placeholder="note_moyenne" value="{{ $data->note_moyenne }}">
                                           
                                </div>
                            </div>
                            <!-- end col -->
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
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-primary shadow-sm" style="min-width: 150px;">
                                        Modifier
                                    </button>
                                </div>
                            </div>
                            <!-- end col -->

                        </div>
                        <!-- end row -->
                    </form>
                </div>

                <div class="d-none code-view">
                    <pre class="language-markup" style="height: 375px;"></pre>
                </div>
            </div>
            <!-- end card-body -->
        </div>
        <!-- end card -->
    </div>

    <div class="col-xxl-2"></div>
</div>
<!-- end row -->

@endsection