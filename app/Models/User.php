<?php

namespace App\Models;

use App\Models\Book;
use App\Models\Order;
use App\Models\Notification;
//use Illuminate\Support\Facades\Notification;
//use Illuminate\Contracts\Auth\MustVerifyEmail;
//use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name','phone','password','role','address','avatar','fcm_token','otp_code','otp_expires_at','phone_verified_at',
'wallet_balance','can_pay_cash','cash_strikes'])]
#[Hidden(['password', 'remember_token', 'otp_code', 'otp_expires_at'])]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable ,HasApiTokens;
   
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        
        return [
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'wallet_balance' => 'decimal:2',
            'can_pay_cash' => 'boolean',
            'cash_strikes' => 'integer',
        ];
    }
    
    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }


    public function favoriteBooks() {
    return $this->belongsToMany(Book::class, 'favorites')->withTimestamps();
    }
}
