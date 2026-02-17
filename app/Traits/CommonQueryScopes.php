<?php

namespace App\Traits;

trait CommonQueryScopes
{
    public function scopeFilterByDate($query, $date)
    {
        if ($date) {
            return $query->whereDate('date', $date);
        }

        return $query;
    }

    public function scopeSearchByTitle($query, $title)
    {
        if ($title) {
            return $query->where('title', 'like', "%{$title}%");
        }

        return $query;
    }
}
