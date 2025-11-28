<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * @return string
     */
    public function welcome(): string
    {
        return "Welcome to Bell Fields Apartment App ".env("APP_ENV")." API Version 1";
    }

    /**
     * @return mixed
     */
    public function getUserId(): int
    {
        return auth()->user()->getAuthIdentifier();
    }

    /**
     * @return Authenticatable|User|null
     */
    public function getUser(): Authenticatable|User|null
    {
        return auth()->user();
    }

    /**
     * Translates an array to pagination
     * @param array $collections
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function arrayPaginator(array $collections, Request $request): LengthAwarePaginator
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 5);
        $limit = !$limit ? 5 : $limit; //if limit was not available or set to 0
        $offset = ($page * $limit) - $limit;

        return new LengthAwarePaginator(
            array_slice($collections, $offset, $limit, false),
            count($collections),
            $limit,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }
}
