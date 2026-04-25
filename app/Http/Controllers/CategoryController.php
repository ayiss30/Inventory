<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        DB::table('categories')->insert([
            'name' => $request->name
        ]);

        return redirect('/categories');
    }

    public function edit($id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name
        ]);

        return redirect('/categories');
    }

    public function destroy($id)
    {
        DB::table('categories')->where('id', $id)->delete();
        return redirect('/categories');
    }
}