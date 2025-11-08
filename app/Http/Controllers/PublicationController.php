<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $publications=Publication::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($publications);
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
            'Title' => 'required|max:255',
            'Type'=> 'required|max:255',
            'Location' => 'required|max:255',
            'Description' => 'required|max:255',
            'Url_imagen'=> 'required|max:255',
            'Data' => 'required|max:255'
            
        ]);

        $publication = Publication::create($request->all());

        return response()->json($publication);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $publication = Publication::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($publication);
    }

    public function update(Request $request, Publication $publication)
    {
        $request->validate([
            'Title' => 'required|max:255',
            'Type'=> 'required|max:255',
            'Location' => 'required|max:255',
            'Description' => 'required|max:255',
            'Url_imagen'=> 'required|max:255',
            'Data' => 'required|max:255'. $publication->id,

        ]);

        $publication->update($request->all());

        return $publication;
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return $publication;
    }

}
