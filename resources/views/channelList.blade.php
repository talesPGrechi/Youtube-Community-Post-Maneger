<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    
    {{-- CABEÇALHO --}}
    <header class="navbar navbar-expand-md d-print-none">
        <div class="container-xl">
            <!-- BEGIN NAVBAR LOGO -->
            <a href="{{ route('home') }}" aria-label="Tabler" class="navbar-brand navbar-brand-autodark me-3"> YTCPM </a>
            <!-- END NAVBAR LOGO -->
            
            {{-- links de navegação --}}
            <ul class="navbar-nav">
                
                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('home') }}">
                        <!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                        <span class="nav-link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"> <path d="M5 12l-2 0l9 -9l9 9l-2 0" /> <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /> <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                        </span>

                        <span class="nav-link-title"> Home </span>
                    </a>
                </li>
                
                <li class="nav-item {{ request()->routeIs('channelList') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('channelList') }}">
                        <!-- Download SVG icon from http://tabler.io/icons/icon/checkbox -->
                        <span class="nav-link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-youtube"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M2 8a4 4 0 0 1 4 -4h12a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-12a4 4 0 0 1 -4 -4v-8" /><path d="M10 9l5 3l-5 3l0 -6" /></svg>
                        </span>

                        <span class="nav-link-title"> Lista de Canais </span>
                    </a>
                </li>
                
                <li class="nav-item {{ request()->routeIs('postList') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('postList') }}">
                        <!-- Download SVG icon from http://tabler.io/icons/icon/checkbox -->
                        <span class="nav-link-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-browser-share"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 8h16" /><path d="M12.5 20h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v7" /><path d="M8 4v4" /><path d="M16 22l5 -5" /><path d="M21 21.5v-4.5h-4.5" /></svg>
                        </span>
                        
                        <span class="nav-link-title"> Procurar Novos Posts </span>
                    </a>
                </li>

            </ul>
            
            <div class="navbar-nav flex-row order-md-last ms-auto">
                
            </div>

        </div>
    </header>

    <div class="page">
    
        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">

                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"><b>Lista de Canais</b></h3>
                                </div>
                                <div class="card-body">

                                    {{-- Adicionar um Canal --}}
                                    <form action="{{ route('channelAdd') }}" method="POST">
                                        @csrf
                                        
                                        <div class="space-y">
                                            <div class="row row-cols-3 g-4  align-items-center">
                                                <div>
                                                    <label class="form-label"> Nome </label>
                                                    <input type="text" name="channel_name" placeholder="Nome do Canal" class="form-control @error('channel_name') is-invalid @enderror">
                                                    {{-- <input value="Youtube" type="text" name="channel_name" placeholder="Nome do Canal" class="form-control @error('channel_name') is-invalid @enderror"> --}}
                                                    @error('channel_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                                <div>
                                                    <label class="form-label"> Identificador </label>
                                                    <input type="text" name="channel_id" placeholder="Ex: UCBR8-60-B28hp2BmDPdntcQ" class="form-control @error('channel_name') is-invalid @enderror">
                                                    {{-- <input value="UCBR8-60-B28hp2BmDPdntcQ" type="text" name="channel_id" placeholder="Ex: UCBR8-60-B28hp2BmDPdntcQ" class="form-control @error('channel_name') is-invalid @enderror"> --}}
                                                    @error('channel_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>

                                                <div class="text-start">
                                                    <button type="submit" class="btn btn-primary btn-2 mt-4">Adicionar </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                
                                <hr>

                                {{-- Tabela com a lista dos canais --}}
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                        <tr>
                                            <th class="">Nome</th>
                                            <th class="">Id</th>
                                            <th class="text-center">Ações</th>
                                            {{-- <th class="w-1"></th> --}}
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($channels as $channel)
                                                <tr>
                                                    <td><h3>{{ $channel->nome }}</h3></td>
                                                    <td><h3>{{ $channel->identificador }}</h3></td>
                                                    <td class="d-flex justify-content-around">

                                                        <form action="{{ route("channelDelete",$channel)}}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary">Excluir</button>
                                                        </form>
                                                        <a href="{{ route("channelLatestPosts",$channel->identificador) }}" class="btn btn-secondary">Últimos 10 Posts</a>
                                                        
                                                    </td>   
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <br>
                                </div>
                            </div>
                            <div class="card-footer">{{ $channels->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
