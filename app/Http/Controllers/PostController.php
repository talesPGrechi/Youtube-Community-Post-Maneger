<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use function PHPUnit\Framework\isEmpty;

class PostController extends Controller
{

    public function index()
    {
        ini_set('max_execution_time', 0); // para evitar timeout do php
        
        // Referência Stack OVerflow
        //https://stackoverflow.com/questions/72223744/extract-youtube-channel-community-feed-data/72235812#72235812
                
        //TESTE
        // $response = Http::get('http://localhost/YouTube-operational-API/channels?part=community&id=UCtkkz6QhP9j4-AdXEF4G_Xg');
        // dd($response->json());        
    
        
        $channels = Channel::all(); //busca todos os canais
        // dd($channels);

        $posts = collect();
        //para cada canal
        foreach ($channels as $key => $channel) {
            //faz a requisição na api
            $response = Http::timeout(-1)->get("http://localhost/YouTube-operational-API/channels?part=community&id=$channel->identificador");
            
            //se o canal não tem posts da comunidade, vai para a próxima iteração do loop
            if(empty($response->json()['items'][0]['community'])) continue;

            //objeto base do post da comuniade
            $community = $response->json()['items'][0]['community'][0];
            // dd($community);

            //se o post já existe no banco, vai para a próxima iteração do loop
            if(Post::where('yt_post_id','=',$community['id'])->first() != null) continue;
            
            //cria o post
            $indexForBiggestChannelThumbnail = count($community["channelThumbnails"]) - 1;
            $posts[] = Post::firstOrCreate([
                'channel_id'        => $channel->id, 
                'text'              => $this->createPostText($community['contentText']), 
                'yt_post_id'        => $community['id'], 
                'data'              => $community['date'],
                'videoId'           => $community['videoId'],
                'channelHandle'     => $community['channelHandle'],
                'image'             => $community["images"][0]["thumbnails"][0]['url'] ?? '',
                'channelThumbnail'  => $community['channelThumbnails'][$indexForBiggestChannelThumbnail]['url']
            ]);
        }
        
        return view('postList',['posts' => $posts]);
    }

    /**
     * Método para formatar o text do post, que pode vir separado em várias partes 
     * caso o post tenha uma imagem, vídeo, etc..
     */
    public function createPostText($contentText): String {
        // dd($contentText);
        
        $string = "";
        foreach ($contentText as $textObject) {
            
            //se o texto tem um link
            if(isset($textObject['url']) && $textObject['url'] != null){
                $url = $textObject['url'];
                $text = $textObject['text'];
                //adiciona uma tag <a>
                $string .= "<a href=$url> $text </a> ";
            }else{
                //se não, adiciona só o texto mesmo
                $string .= $textObject['text'] . " ";
            }

            $string .= "<br><br>";
        }
        $string = nl2br($string); //insere <br> nos \n da string
        // dd("String",$string);
        return $string;
    }

    /**
     * Método para pegar os últimos 10 posts de um canal específico 
     */
    public function channelLatestPosts($channelID){
        //busca o canal
        $channel = Channel::where('identificador','=',$channelID)->first();
        // dd($channel);

        // faz a requisição
        $response = Http::timeout(-1)->get("http://localhost/YouTube-operational-API/channels?part=community&id=$channelID");
        
        if(empty($response->json()['items'][0]['community'])) {dd("sem item");};

        //objeto com os últimos posts da comuniade
        $community = $response->json()['items'][0]['community'];
        
        $posts = collect();
        foreach ($community as $communityPost) {
            // dd($communityPost);
            $indexForBiggestChannelThumbnail = count($communityPost["channelThumbnails"]) - 1;

            //cria o objeto Post para ser exibido na tela
            $post = new Post();
            $post->channel_id = $channelID;
            $post->text = $this->createPostText($communityPost['contentText']);
            $post->yt_post_id =         $communityPost['id'];
            $post->data =               $communityPost['date'];
            $post->videoId =            $communityPost['videoId'];
            $post->channelHandle =      $communityPost['channelHandle'];
            $post->image =              $communityPost["images"][0]["thumbnails"][0]['url'] ?? '';
            $post->channelThumbnail =   $communityPost['channelThumbnails'][$indexForBiggestChannelThumbnail]['url'];
            
            $post->created_at = Carbon::now();
            $post->updated_at = Carbon::now();
            $posts[] = $post;
        }

        // dd($posts);
        return view('channelLatestPosts',['posts' => $posts, 'identificador' => $channelID, 'channel' => $channel]);
    }
}
