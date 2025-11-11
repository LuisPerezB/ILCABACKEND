<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
//use Illuminate\Support\Facades\Mail;
//use App\Mail\ForgotPassword;
use Illuminate\Http\Request;
//use DB;
//use Mail;
//use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\UserCompanies;
//use App\Models\Company;

class AuthController extends Controller
{

    public function retornaCompany(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required',
                'token' => 'required|string'
            ]);
            $userFromToken = JWTAuth::setToken($request->token)->authenticate();

            if (!$userFromToken) {
                return response()->json(['error' => 'Token inválido o usuario no encontrado.'], 401);
            }

            // Verifica que el token corresponda al mismo usuario
            if ($userFromToken->id != $request->user_id) {
                return response()->json(['error' => 'Token no corresponde al usuario.'], 403);
            }


            $user = User::find($request->user_id);
            $companies = $user->companies;
            return response()->json([
                'companias' => $companies
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function retornaOptions(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required',
                'company_id' => 'required',
                'token' => 'required|string'
            ]);
            //$request->company_id;
            $userCompany = UserCompanies::where('user_id', $request->user_id)
                ->where('company_id', $request->company_id)
                ->with([
                    'Company', // datos de la compañía
                    'ProfilesUserComp.RolDet.Option' // toda la cadena de accesos
                ])
                ->first();

            return $this->parsearCompany($userCompany);
            //dd($userCompany);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    private function parsearCompany($userCompany)
    {
        //$uc = $company->UserCompany->first();
        $profiles = $userCompany->ProfilesUserComp->map(function ($profile) {
            $option = optional($profile->RolDet->Option);

            return [
                'option' => [
                    'nombre' => $option->nombre,
                    'url' => $option->url,
                ],
                'permisos' => [
                    'est_create' => $profile->est_create,
                    'est_read' => $profile->est_read,
                    'est_update' => $profile->est_update,
                    'est_delete' => $profile->est_delete,
                    'est_print' => $profile->est_print,
                    'est_export' => $profile->est_export,
                    'est_comod1' => $profile->est_comod1,
                    'est_comod2' => $profile->est_comod2,
                    'est_comod3' => $profile->est_comod3,
                    'est_comod4' => $profile->est_comod4,
                    'est_comod5' => $profile->est_comod5,
                    'est_comod6' => $profile->est_comod6,
                    'est_comod7' => $profile->est_comod7,
                    'est_comod8' => $profile->est_comod8,
                    'est_comod9' => $profile->est_comod9,
                    'est_comod10' => $profile->est_comod10,
                ]
            ];
        })->unique(fn($item) => $item['option']['url'])->values();

        return [
            // Perfiles / opciones del usuario en esta compañía
            'profiles_user_comp' => $profiles,
        ];
    }
}
