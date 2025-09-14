<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UsuariosController extends Controller
{
    //

public function mostarregistro()
    {
        //dd('pagina 03');
        return view('registro');
    }

    public function hacerregistro(Request $request){

        //dd($request);
        $request->validate([
            'nombre'=>'required|max:50|regex:/^[A-Za-z\s]+$/',
            'email'=>'required|unique:users|min:5',
            'password'=>'required|confirmed|min:3'
        ]);
       $rol = 'usuario';
       User::create([
         'name'=>$request->nombre,
         'rol'=>$rol,
            'email'=>$request->email,
            'password'=> $request->password, // encriptar password
       ]);

       return back()->with('mensaje','Usuario registrado correctamente');

    }
    

}
