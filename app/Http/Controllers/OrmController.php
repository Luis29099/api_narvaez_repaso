<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function consulta(){
        $category=Category::find(1);
         return $category->publications;
    }
}
