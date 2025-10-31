<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Validator; // * Paquete para validaciones de datos

class UserController extends Controller
{
    // * Obtener todos los usuarios
    public function index()
    {
        $users = Users::all();

        if($users->isEmpty()) {
            $data = [
                'users' => 'No hay usuarios actualmente',
                'status' => 200
            ];
            return response()->json($data, status: 200);
        }

            $data = [
                'users' => $users,
                'status' => 200
            ];
            return response()->json($data, status: 200);
        
    }

    // * Enviar usuarios
    public function store(Request $request)                        
    {
            $validator = Validator::make($request->all(), 
            ['name' => 'required|max:255',
            'email' => 'required|email|unique:user',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French'
            ]
        );

        if($validator->fails()) {
            $data = [
            'message' => 'Error en la validacion de los datos',
            'error' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        $users = Users::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language
        ]);

        if(!$users) {
            $data = [
                'message' => 'Error al crear usuario',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'users' => $users,
            'status' => 201
        ];

        return response()->json($data, 201);
    }

    // * Obtener un usuario
    public function show($id)
    {
        $user = Users::find($id);

        if(!$user) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'user' => $user,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    // * Eliminar un usuario
    public function destroy($id)
    {
        $user = Users::find($id);

        if(!$user) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $user->delete();

        $data = [
            'user' => 'Usuario eliminado',
            'status' => 200
        ];

        return response()->json($data, 200);
        
    }

    // * Actualizar un usuario
    public function update(Request $request, $id)
    {
         $user = Users::find($id);

        if(!$user) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

          $validator = Validator::make($request->all(), 
            ['name' => 'required|max:255',
            'email' => 'required|email|unique:user',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French'
            ]
        );

        if($validator->fails()) {
            $data = [
            'message' => 'Error en la validacion de los datos',
            'error' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->language = $request->language;

        $user->save();

        $data = [
            'message' => "Usuario actualizado correctamente",
            'status' => 200
        ];

        return response()->json($data, 200);


    }

    // * Actualizar un usuario parcialmente
    public function updatePartial(Request $request, $id)
    {
        $user = Users::find($id);

        if(!$user) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

          $validator = Validator::make($request->all(), 
            ['name' => 'max:255',
            'email' => 'email|unique:user',
            'phone' => 'digits:10',
            'language' => 'in:English,Spanish,French'
            ]
        );

        if($validator->fails()) {
            $data = [
            'message' => 'Error en la validacion de los datos',
            'error' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        if($request->has('name')) {
            $user->name = $request->name;
        }

        if($request->has('email')) {
            $user->email = $request->email;
        }

        if($request->has('phone')) {
            $user->phone = $request->phone;
        }

        if($request->has('language')) {
            $user->language = $request->language;
        }

        $user->save();

        $data = [
            'message' => "Usuario actualizado correctamente",
            'status' => 200
        ];

        return response()->json($data, 200);   
    }
}


