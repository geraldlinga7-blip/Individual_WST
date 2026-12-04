<?php

namespace App\Http\Filters\V1;

class ProductFilter extends QueryFilter
{
    // The columns clients may sort products by
    protected array $sortable = [
        'product',
        'status',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * ?createdAt=2026-01-01,2026-12-31
     */
    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }

    /**
     * ?updatedAt=2026-01-01,2026-12-31
     */
    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    /**
     * ?include=author loads the author. Only relationship names on the
     * allowed list are accepted, so clients cannot request anything else.
     */
    public function include($value)
    {
        $allowed = array_intersect(explode(',', $value), ['author']);

        return $this->builder->with($allowed);
    }

    /**
     * ?status=A    or    ?status=A,H    (one or several statuses)
     */
    public function status($value)
    {
        return $this->builder->whereIn('status', explode(',', $value));
    }

    /**
     * ?product=*phone*    (the * wildcard becomes SQL's % in a LIKE search)
     */
    public function product($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('product', 'like', $likeStr);
    }
}
