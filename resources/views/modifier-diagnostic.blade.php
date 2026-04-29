@extends('theme')
@section('contenu')
@section('title') Modifier {{$data->description}} @endsection

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"> modifier diagonstic</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"> diagonstics</a></li>
                                        <li class="breadcrumb-item active"> modifier diagonstic</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1"> modifier diagonstic</h4>
                                    <div class="flex-shrink-0">
                                        
                                    </div>
                                </div><!-- end card header -->

                                <div class="card-body">
                
                                    <div class="live-preview">
                                        <form action="/modifDiagonstic" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label"> description</label>
                                                        <input type="text" class="form-control" placeholder="description" id="firstNameinput" name="description" value="{{$data->description}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">date</label>
                                                        <input type="date" class="form-control" placeholder="date" id="lastNameinput" name="date" value="{{$data->date}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">gravite</label>
                                                        <input type="string" class="form-control" placeholder="gravite" id="compnayNameinput" name="gravite" value="{{$data->gravite}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">docteurId</label>
                                                        <input type="integer" class="form-control" placeholder="docteurId" id="compnayNameinput" name="docteurId" value="{{$data->docteurId}}">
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
                                        <pre class="language-markup" style="height: 375px;">

                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-xxl-2"></div>

                        
                    </div>
                    <!--end row-->
@endsection
                   

                    

                   

                    

              