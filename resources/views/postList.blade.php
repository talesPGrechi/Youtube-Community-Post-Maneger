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

    {{-- Caso não tenha nenhum novo post --}}
    @if (count($posts) == 0)
        {{-- <div class="page justify-content-center h-25"> --}}
        <div class="d-flex flex-column justify-content-center h-50" style="position: relative">
            <div class="container container-tight py-4 mb-5">
                
                <div class="text-center mb-4"> </div>
                
                <div class="card ">
                    <div class="card-body">
                        
                        <h2 class="h2 text-center mb-4">Nenhum Novo Post Encontrado</h2>
                        
                        <div class="row">
                            <div class="col">
                                <a href="{{ route('home') }}" class="btn btn-primary btn-4 w-100">
                                    Voltar para Página Inicial
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    @else
        {{-- para cada post, coloca um card --}}
        <div class="page ">
            <div class="container container-tight py-4">
                @foreach ($posts as $post)

                    <div class="card d-flex flex-column mb-3">
                        {{-- Link para o canal, na parte de cima --}}
                        <div class="d-flex align-items-center pt-4 mt-auto ms-4 pb-4" 
                            onclick="window.open('{{ 'https://www.youtube.com/channel/' . $post->channel()->first()->identificador }}', '_blank');"
                            style="cursor: pointer;">
                            
                            {{-- thumbnail do canal --}}
                            <span class="avatar avatar-xl" style="background-image: url({{ $post->channelThumbnail }})"></span>
                            
                            {{-- data do post --}}
                            <div class="ms-3">
                                <a target="_blank" href="{{ 'https://www.youtube.com/channel/' . $post->channel()->first()->identificador }}" class="text-body">{{ $post->channel()->first()->nome }}</a>
                                <div class="text-secondary">{{ $post->data . ' atrás'}}</div>
                            </div>

                        </div>

                        <div class="hr my-0"></div>
                        
                        {{-- Link para o post, na parte de baixo --}}
                        <div class="card-body d-flex flex-column ms-1" 
                            onclick="window.open('{{ 'https://www.youtube.com/post/' . $post->yt_post_id }}','_blank');"
                            style="cursor: pointer;">
                            
                            {{-- texto do post --}}
                            <h3 class="card-title">
                                <span target="_blank" href="{{ 'https://www.youtube.com/post/'. $post->yt_post_id }}">{!! $post->text !!}</span>
                            </h3>
                            
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    
</body>
</html>
