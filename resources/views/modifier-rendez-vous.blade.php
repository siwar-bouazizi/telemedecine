@extends('theme')
@section('contenu')
@section('title')Modifier {{$data->date}} @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> modifier rendez-vous</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"> rendez-vous</a></li>
                                        <li class="breadcrumb-item active"> modifier rendez-vous</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1"> modifier rendez-vous</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                
                                    <div class="live-preview">
                                        <form action="/modifRendezvous" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label"> date</label>
                                                        <input type="date" class="form-control" placeholder="date" id="firstNameinput" name="date" value="{{$data->date}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">heure</label>
                                                        <input type="time" class="form-control" placeholder="heure" id="lastNameinput" name="heure"value="{{$data->heure}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">statut</label>
                                                        <select class="form-control" name="statut" value="{{$data->statut}}">
                                                    <option value="EN_ATTENTE">En attente</option>
                                                    <option value="CONFIRME">Confirmé</option>
                                                    <option value="ANNULE">Annulé</option>
                                                    <option value="TERMINE">Terminé</option>
                                                     </select>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">motif</label>
                                                        <input type="text" class="form-control" placeholder="motif" id="compnayNameinput" name="motif" value="{{$data->motif}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">type_consultation</label>
                                                        <input type="text" class="form-control" placeholder="type_consultation" id="compnayNameinput" name="type_consultation" value="{{$data->type_consultation}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">lien_visio</label>
                                                        <input type="text" class="form-control" placeholder="lien_visio" id="compnayNameinput" name="lien_visio" value="{{$data->lien_visio}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">remarques</label>
                                                        <input type="text" class="form-control" placeholder="remarques" id="compnayNameinput" name="remarques" value="{{$data->remarques}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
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
                   

                    

                   

                    

              