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

    
    <div class="page ">
      <div class="container container-tight py-4">
        
        <div class="text-center mb-4"></div>
        
        <div class="card mt-5">
          
          <div class="card-body">
            <h2 class="h2 text-center mb-4">YOUTUBE COMMUNITY POST MANEGER</h2>
            
            <div class="text-center mb-4" >ARMAZENANDO DADOS DE <b>{{ $channelCount }}</b> CANAIS E <b>{{ $postsCount }}</b> POSTS</div>
            
            <div class="row">

              <div class="col">
                <a href="{{ route('channelList') }}" class="btn btn-primary btn-4 w-100">
                    Gerenciar Canais
                </a>
              </div>

              <div class="col">
                <a href="{{ route('postList') }}" class="btn btn-primary btn-4 w-100">
                  Procurar Novos Posts
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  
</body>
</html>
