<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use Illuminate\Http\Request;

class LegalCaseController extends Controller
{

    /**
     * Display a listing of the legal cases.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $cases = LegalCase::query()->paginate(10);
        return view('admin.legal_cases.index', compact('cases'));
    }

    /**
     * Show the form for creating a new legal case.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.legal_cases.create');
    }

    /**
     * Show the form for editing the specified legal case.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */

    public function edit($id)
    {
        return view('admin.legal_cases.edit', compact('id'));
    }

    /**
     * Display a listing of archived legal cases.
     *
     * @return \Illuminate\View\View
     */
    public function archive()
    {
        $cases = LegalCase::archived()->paginate(10); // ✅ استخدام السكوب الموجود
        return view('admin.legal_cases.archive', compact('cases'));
    }
}
