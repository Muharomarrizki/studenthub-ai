<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Schedule;
use App\Models\Assignment;
use App\Models\FileRepository;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Chat;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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

    // Relasi ke Schedule
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Relasi ke Assignment
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    // Relasi ke File Repository
    public function fileRepositories()
    {
        return $this->hasMany(FileRepository::class);
    }

    // Relasi ke Profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // Relasi ke Skill
    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    // Relasi ke Certificate
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    // Relasi ke Project
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Relasi ke Chat AI
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }
}