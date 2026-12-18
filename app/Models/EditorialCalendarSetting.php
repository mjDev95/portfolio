<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialCalendarSetting extends Model
{
    protected $fillable = [
        'year',
        'people_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'people_count' => 'integer',
        ];
    }

    /**
     * Retrieve the active editorial calendar settings or initialize defaults.
     */
    public static function current(): self
    {
        return self::first() ?? self::create([
            'year' => 2027,
            'people_count' => 10,
        ]);
    }
}
