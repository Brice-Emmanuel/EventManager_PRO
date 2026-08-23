<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'location',
        'max_capacity',
        'image',
        'status',
        'category',
        'created_by',
    ];

    protected $casts = [
        'date' => 'datetime',
        'time' => 'date',
        'max_capacity' => 'integer',
    ];

    /**
     * L'utilisateur qui a créé l'événement.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Alias pour la relation creator
     */
    public function user()
    {
        return $this->creator();
    }

    /**
     * Les inscriptions associées à l'événement.
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Calcule le nombre de places disponibles.
     */
    public function getAvailablePlacesAttribute()
    {
        // Si registrations_count est disponible (via withCount), on l'utilise
        if (isset($this->attributes['registrations_count'])) {
            return $this->max_capacity - $this->attributes['registrations_count'];
        }

        // Sinon, compte les inscriptions confirmées
        $confirmedCount = $this->relationLoaded('registrations')
            ? $this->registrations->where('status', 'confirmed')->count()
            : $this->registrations()->where('status', 'confirmed')->count();

        return max(0, $this->max_capacity - $confirmedCount);
    }

    /**
     * Vérifie si l'événement est complet.
     */
    public function isFull()
    {
        return $this->available_places <= 0;
    }

    /**
     * Vérifie si un utilisateur est inscrit et confirmé.
     */
    public function isUserRegistered($userId)
    {
        if ($this->relationLoaded('registrations')) {
            return $this->registrations
                ->where('user_id', $userId)
                ->where('status', 'confirmed')
                ->isNotEmpty();
        }

        return $this->registrations()
            ->where('user_id', $userId)
            ->where('status', 'confirmed')
            ->exists();
    }

    /**
     * Retourne l'URL complète de l'image, qu'elle soit externe (URL) ou stockée localement.
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        // Si c'est déjà une URL complète (ex: images de test), on la retourne telle quelle
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Sinon, c'est un fichier stocké localement
        return asset('storage/' . $this->image);
    }
}