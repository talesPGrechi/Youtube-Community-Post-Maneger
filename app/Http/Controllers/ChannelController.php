<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use Illuminate\Http\Request;

class ChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $channels = Channel::all();
        $channels = Channel::paginate(30);
        // dd($channels);
        
        return view("channelList", ['channels' => $channels]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'channel_name'  => ['required', 'unique:channels,nome'],
            'channel_id'    => ['required', 'unique:channels,identificador', 'size:24']
        ],[
            'channel_name.required' => 'Insira o nome do canal!',
            'channel_name.unique'   => 'O nome desse canal já foi inserido!',
            
            'channel_id.required'   => 'Insira o identificador do canal!',
            'channel_id.unique'     => 'Este identificador já foi inserido!',
            'channel_id.size'       => 'O identificadordeve ter 24 caracteres!',
        ]);

        Channel::create(['nome' => $request->channel_name, 'identificador' => $request->channel_id]);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Channel $channel)
    {
        // dd($channel);
        $channel->delete();
        return redirect()->back(); 
    }
}
