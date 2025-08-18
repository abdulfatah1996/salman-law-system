<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;

class CaseSessionController extends Controller
{
    public function index()
    {
        return view('admin.case_sessions.index');
    }
}
