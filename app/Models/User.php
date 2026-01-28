<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
        'avatar',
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

    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    /**
     * Get the user's avatar URL or generate a default one.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Generate a beautiful gradient avatar with initials
        return $this->generateGradientAvatar();
    }

    /**
     * Get user initials for avatar.
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, 2));
    }

    /**
     * Generate a gradient avatar URL using UI Avatars service.
     */
    private function generateGradientAvatar(): string
    {
        $initials = $this->initials;

        // Gold gradient colors for the avatar
        $backgrounds = ['D4AF37', 'FFD700', 'b8860b', 'DAA520', 'F4C430'];
        $index = ord($initials[0]) % count($backgrounds);
        $bgColor = $backgrounds[$index];

        return "https://ui-avatars.com/api/?" . http_build_query([
            'name' => $initials,
            'size' => 200,
            'background' => $bgColor,
            'color' => '000000',
            'bold' => true,
            'font-size' => 0.4,
        ]);
    }
}
