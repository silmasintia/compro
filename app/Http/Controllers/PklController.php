<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PklModel;

class PklController extends Controller
{
    public function index() {
        $pkl = PklModel::all();
        return view('pkl.index', compact('pkl'));
    }
}