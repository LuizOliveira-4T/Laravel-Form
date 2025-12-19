<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    function addUser(Request $request){
        echo "Bem-vindo, $request->fname!";
    }
}