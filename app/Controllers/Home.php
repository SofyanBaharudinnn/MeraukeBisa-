<?php

namespace App\Controllers;

use App\Models\PlaceModel;  

class Home extends BaseController
{
  public function index()
    {
       helper('text');
        $placeModel = new PlaceModel();
        $data = [
        'title' => 'Selamat Datang di MeraukeBisa!'
    ];
    return view('home', $data);
}
}
