<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class Son extends Model
{
    protected $fillable = ['nom', 'description', 'url', 'format', 'duree', 'style_id', 'ambiance_id', 'user_id'];
    public static function formats(): Collection
    {
        return static::query()
            ->whereNotNull('format')
            ->where('format', '<>', '')
            ->distinct()
            ->orderBy('format')
            ->pluck('format');
    }

    protected function urlComplete(): Attribute
    {
        return Attribute::get(fn () => asset('storage/Sons/' . $this->url));
    }

    protected function createdAtFormatted(): Attribute
    {
        return Attribute::get(fn () => $this->created_at?->format('d/m/Y H:i'));
    }

    protected function dureeFormatted(): Attribute
    {
        return Attribute::get(fn () => $this->secondesVersMinutesSecondes($this->duree));
    }

    public function style()
    {
        return $this->belongsTo(Style::class);
    }

    public function ambiance()
    {
        return $this->belongsTo(Ambiance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    public function favori()
    {
        return $this->hasOne(Favori::class)->where('user_id', Auth::id());
    }    

    /**
     * Convertit une durée en secondes au format mm:ss.
     *
     * @param  int|null  $secondes
     * @return string
     */
    function secondesVersMinutesSecondes(?int $secondes): string
    {
        if ($secondes === null) {
            return '00:00';
        }

        $signe = $secondes < 0 ? '-' : '';
        $secondes = abs($secondes);

        $minutes = intdiv($secondes, 60);
        $reste   = $secondes % 60;

        return sprintf('%s%02d:%02d', $signe, $minutes, $reste);
    }

}