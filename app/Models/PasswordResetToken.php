<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    use HasFactory;

    //
    protected $fillable = ['email', 'token', 'expires_at'];

    // No timestamps for this model
    public $timestamps = false;
}
