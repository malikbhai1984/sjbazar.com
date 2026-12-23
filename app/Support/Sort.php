<?php

namespace App\Support;

class Sort
{
    public const OPTIONS = ['' => 'Newly listed', 'relevant' => 'Most relevant', 'low' => 'Lowest price', 'high' => 'Highest price'];

    public static function apply($query)
    {
        $sort = request()->string('sort')->toString();
        if ($sort === 'low' || $sort === 'high') {
            return $query->orderByRaw('price is null')->orderBy('price', $sort === 'low' ? 'asc' : 'desc')->latest();
        }
        if ($sort === 'relevant') {
            if ($term = trim(request()->string('q')->toString())) {
                $query->orderByRaw('case when title like ? then 0 else 1 end', ['%'.$term.'%']);
            }
            $query->orderByDesc('is_featured');
        }

        if ($sort === '') $query->orderByDesc('is_featured');

        return $query->latest();
    }

    public static function list($ads)
    {
        return match (request()->string('sort')->toString()) {
            'low' => $ads->sortBy(fn ($a) => $a->price ?? PHP_INT_MAX),
            'high' => $ads->sortByDesc(fn ($a) => $a->price ?? -1),
            default => request('sort') === 'relevant' ? $ads : $ads->sortByDesc('created_at'),
        };
    }
}