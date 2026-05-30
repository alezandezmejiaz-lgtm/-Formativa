<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
#[Table('musicas')]
#[fillable(['nombre','duracion','genero','artista'])]
class Musica extends Model
{
    
}
