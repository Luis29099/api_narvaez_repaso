<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $profiles=Profile::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($profiles);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'Photo' => 'required|max:255',
            'Vereda'=> 'required|max:255',
            'Phone' => 'required|max:255'
            
        ]);

        $profile = Profile::create($request->all());

        return response()->json($profile);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $profile = Profile::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($profile);
    }

    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'Photo' => 'required|max:255',
            'Vereda'=> 'required|max:255',
            'Phone' => 'required|max:255'. $profile->id,

        ]);

        $profile->update($request->all());

        return $profile;
    }

    public function destroy(Profile $profile)
    {
        $profile->delete();
        return $profile;
    }
}
