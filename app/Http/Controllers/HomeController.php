<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;

use App\User;

class HomeController extends Controller
{
    public function __construct(){
       parent::__construct();
    }
    
    /**
     * Display a home of the resource.
     *
     * @return Response
     */

    public function index()
    {
        $data=array();
        $data["ourmentor"]=User::where(array('user_type' => "M",'status'=>1))->paginate(15);
        return view('homes.index', compact('data'));
    }

}
