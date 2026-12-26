<?php

namespace App\Http\Controllers;

use App\Models\Formatur;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function indexAdmin() {
        return view('admin.home');
    }
    
    public function direct() {
       return redirect()->route('vote.token');
    }
}
