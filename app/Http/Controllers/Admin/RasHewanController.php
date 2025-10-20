<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
class RasHewanController extends Controller{
        public function index() {
            $ras = RasHewan::all();
            return view('admin.ras-hewan.index', compact('ras'));
        }
}
