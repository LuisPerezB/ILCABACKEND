<?php

namespace App\Mail;

use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    protected $table = 'password_resets';
    protected $connection = 'conexion1';
    protected $primaryKey = 'email';
    public $incrementing = false; // importante si la PK no es numérica
    protected $keyType = 'string'; // ya que el email es texto
    //  public function getDateFormat() {
    // 	return getFormatDate();
    // }

    protected $fillable = [
        'email',
        'token'
    ];
}
