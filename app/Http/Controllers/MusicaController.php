<?php

namespace App\Http\Controllers;
use App\Models\Musica;
use Illuminate\Http\Request;
class MusicaController extends Controller
{
    public function getMusicas(){
    $musica = Musica::all();
    return response()->json($musica);
    }

public function getMusica($id){
    $musica = Musica::find($id);
    if($musica){
    return response()->json($musica,200);
    }else{
        return response()->json(['message' => '  Genero de la musica no encontrada'], 404);
    }
}

public function createMusica(Request $request){
    $musica = new Musica();
    $musica->nombre=$request->nombre;
    $musica->duracion=$request->duracion;
    $musica->genero=$request->genero;
    $musica->artista=$request->artista;
    $musica->save();
    return response()->json(
    [
        'message' => 'Genero de la musica creada exitosamente',
                'musica' => $musica
    ],201);
}
public function updateMusica($id,Request $request){
    $musica = Musica::find($id);
    if($musica){
    $musica->nombre=$request->nombre;
    $musica->duracion=$request->duracion;
    $musica->genero=$request->genero;
    $musica->artista=$request->artista;
    $musica->save();
    return response()->json(['message' => 'Genero de la musica Actulizada','musica'=>$musica],200);
    }else{
        return response()->json(['message' => 'Genero de la musica  no encontrada'], 404);
    }
}
public function deleteMusica($id){
    $musica = Musica::find($id);
    if($musica){
        $musica->delete();
    return response()->json(['message' => 'Genero de la musica  eleminada exitosamente'],200);
    }else{
        return response()->json(['message' => 'Genero de la musica  no encontrada'], 404);
    }
}
}