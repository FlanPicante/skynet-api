<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
   
    public function index(Request $request)
    {
        $query = Status::all();

        return response()->json($query);
    }
}