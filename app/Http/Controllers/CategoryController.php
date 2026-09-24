<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function store( StoreCategoryRequest $request ): RedirectResponse
    {
        $request->user()?->can( 'create events' );

        $slug = trim( (string) $request->input( 'slug', '' ) );
        $name = trim( (string) $request->input( 'name', '' ) );

        $category = Category::firstOrCreate(
            [
                'slug' => $slug !== '' ? $slug : Str::slug( $name ),
            ],
            [
                'name' => $name,
                'slug' => $slug !== '' ? $slug : Str::slug( $name ),
            ]
        );

        return back()->with( 'success', 'Category created successfully.' )->with( 'new_category_id', $category->id );
    }
}
