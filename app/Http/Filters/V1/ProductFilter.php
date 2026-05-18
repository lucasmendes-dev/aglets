<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductFilter
{
    public function __construct(protected Request $request) {}

    public function apply(Builder $query): Builder
    {
        return $query
            ->when(
                $this->request->filled('name'),
                fn (Builder $q) =>
                    $q->where('name', 'like', '%' . $this->request->name . '%')
            )
            ->when(
                $this->request->filled('min_price'),
                fn (Builder $q) =>
                    $q->where('price', '>=', $this->request->min_price)
            )
            ->when(
                $this->request->filled('max_price'),
                fn (Builder $q) =>
                    $q->where('price', '<=', $this->request->max_price)
            )
            ->when(
                $this->request->filled('min_quantity'),
                fn (Builder $q) =>
                    $q->where('quantity', '>=', $this->request->min_quantity)
            )
            ->when(
                $this->request->filled('max_quantity'),
                fn (Builder $q) =>
                    $q->where('quantity', '<=', $this->request->max_quantity)
            );
    }
}
