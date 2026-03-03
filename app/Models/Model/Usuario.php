<?php

namespace App\Models\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class Usuario extends Model
{
    protected $connection = 'sqlite';
    protected $table = 'usuario';
    protected $fillable = ['nome', 'email', 'data_cadastro'];

    public static function listar(int $limite){
        $sql = self::select([
            "id",
            "nome",
            "email",
            "data_cadastro",
        ])
        ->limit($limite)
        ->get();
        
    }

    public static function cadastrar(Request $request){
        $sql = self::create([
            "nome"=> $request->input("nome"),
            "email"=> $request->input("email"),
            "data_cadastro"=> DB::raw('datetime("now")'),
        ]);

        dd($sql, $request->all());
    }

}
