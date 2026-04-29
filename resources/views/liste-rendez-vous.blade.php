@extends('theme')
@section('contenu')
<style>
  table td, table th {
    white-space: nowrap;
}

table th:nth-last-child(1),
table td:nth-last-child(1),
table th:nth-last-child(2),
table td:nth-last-child(2){
    width: 1%;
}
</style>
@section('title') Liste rendez-vous @endsection
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">liste rendez-vous</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"> rendez-vouss</a></li>
                                        <li class="breadcrumb-item active">liste rendez-vous</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1">liste rendez-vous</h4>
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
                                    










                                           <table class="table align-middle table-nowrap mb-0" style="width:auto;">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col">date</th>
                                                        <th scope="col">heure</th>
                                                        <th scope="col"> heure</th>
                                                        <th scope="col">statut</th>
                                                        <th scope="col"> motif</th>
                                                        <th scope="col">type_consultation</th>
                                                        <th scope="col"> lien_visio
                                                            <th scope="col">remarques</th>
                                                             <th scope="col">statut</th>
                                                             <th scope="col">Action</th>
                                                              <th scope="col">Bloquer</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($data as $item)
                                                    <tr>
                                                        <th scope="row"><a href="#" class="fw-medium">{{ $loop->iteration }}</a></th>
                                                        <td>{{$item->date}}</td>
                                                        <td>{{$item->heure}}</td>
                                                        <td>{{$item->statut}}</td>
                                                        <td>{{$item->motif}}</td>
                                                        <td>{{$item->statut}}</td>
                                                        <td>{{$item->type_consultation}}</td>
                                                        <td>{{$item->lien_visio}}</td>
                                                        <td>{{$item->remarques}}</td>
                                                                        <td>
                                                      @if($item->blocked == 0)
                                                <span style="color: green;">Débloqué</span>
                                                        @else
                                                    <span style="color: red;">Bloqué</span>
                                                           @endif
                                                           </td>

                                                         
                                                           <td class="align-middle p-1" style="white-space: nowrap;"> 
                                                              <a  href="/modifier-rendez-vous/{{$item->id}}" class="btn btn-primary">   <i class="bx bx-edit-alt"></i> Modifier</a>
                                                        <a href="/suppRendezvous/{{$item->id}}" class="btn btn-danger"> <i class="bx bx-trash"></i> Supprimer</a>
                                                      <td class="p-0 align-middle" style="white-space: nowrap;">
                                                    @if(!in_array($item->role, ['admin', 'contact']))
                                                   @if($item->blocked == 0)
                                         <a href="{{ route('user.block', $item->id) }}" class="btn btn-warning">Bloquer</a>
                                              @else
                                         <a href="{{ route('user.unblock', $item->id) }}" class="btn btn-success">Débloquer</a>
                                                         @endif
                                                         @endif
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
              