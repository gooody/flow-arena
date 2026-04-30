<?php

namespace Modules\Spa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SpaController extends Controller
{
    /**
     * Display a page.
     */
    public function index()
    {
        return view('spa');
    }

}
