<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPassword;
use Illuminate\Http\Request;
//use DB;
//use DB;
use Illuminate\Support\Str;
//2use Mail;
//use Illuminate\Support\Facades\Hash;
//use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Mail\PasswordReset;


class ForgotPasswordController extends Controller
{
    // private function validarEmail($email)
    // {
    //     $userData = User::where('email', $email);
    //     if (!empty($userData->estatus == 1) && $userData->active_directory === 'N' && $userData->bloqueo != 1 && $userData->deleted_at == null) {
    //         return response()->json(['flag' => '1']);
    //     }
    //     return $this->handleAuthFail($userData);
    // }


    private function handleAuthFail($user)
    {
        if (empty($user))
            return response()->json(['error' => 'El usuario no existe.']);
        else if ($user->estatus != 1)
            return response()->json(['error' => 'El usuario no se activó aún.']);
        else if ($user->active_directory !== 'N')
            return response()->json(['error' => 'No puede cambiar clave en usuario de Active Directory']);
        else if (!empty($user->deleted_at))
            return response()->json(['error' => 'El usuario se ha eliminado.']);
        else if (!empty($user->bloqueo == 1))
            return response()->json(['error' => 'El usuario esta bloqueado']);
        //return response()->json(['error' => 'El usuario no existe.']);
    }


    public function forgotPassword(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email']);

            $user = User::where('email', $request->email)->first();

            if ($resp = $this->handleAuthFail($user)) {
                return $resp;
            }

            $token = Str::random(40);
            //dd($user);
            PasswordReset::updateOrCreate(
                ['email' => $request->email], // condición (si existe, actualiza)
                [
                    'token' => $token,
                    'updated_at' => now(),
                    'created_at' => now(), // opcional si la tabla lo usa
                ]
            );
            $this->sendPasswordReset($user, $token);
            return response()->json(["status" => true, "mensaje" => "Correo de recuperación enviado"]);
        } catch (\Exception $e) {
            return response()->json(["status" => false, "mensaje" => $e->getMessage()]);
        }
    }


    //$email = $request->input('email');
    //$user = User::where('email', $email)->first();
    //$up = PasswordReset::where('email', $email)->first();





    public function sendPasswordReset($user, $token)
    {
        $nombre = $user->nombre . '-' . $user->apellido;
        Mail::to($user->email, $nombre)->send(new ForgotPassword($user->email, $nombre, $token));
    }
}
