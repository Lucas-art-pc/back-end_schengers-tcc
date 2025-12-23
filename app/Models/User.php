<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'dateBirth_std',
        'telephone_std',
        'formation_std',
        'plan_std',
        'password',
        'fk_id_plan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->public_id_user)) {
                $user->public_id_user = (string) Str::uuid();
            }
        });
    }


    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'rel_student_course',
            'fk_id_student',
            'fk_id_course',
            'id',
            'id_course'
        );
    }

    public function plan()
    {
        return $this->belongsTo(Plans::class, 'fk_id_plan', 'id_plan');
    }


    public function isPremium()
    {
        return $this->plan?->slug_plan === 'premium';
    }



}
