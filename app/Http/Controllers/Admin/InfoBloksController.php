<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\infobloks;
use Illuminate\Http\Request;

class InfoBloksController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $infobloks = infobloks::query()->
        //active()->
        orderByDesc('sort')->orderBy('name')->paginate(15);
        return view('admin.infobloks.index', compact('infobloks'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.infobloks.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        infobloks::create($request->all());
        return redirect()->route('admin.infobloks.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\infobloks  $infobloks
     * @return \Illuminate\Http\Response
     */
    public function show(infobloks $infobloks)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\infobloks  $infoblok
     * @return \Illuminate\Http\Response
     */
    public function edit(infobloks $infoblok)
    {
        return view('admin.infobloks.edit', compact('infoblok'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\infobloks  $infobloks
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, infobloks $infoblok)
    {
        $infoblok->update($request->all());
        return redirect()->route('admin.infobloks.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\infobloks  $infobloks
     * @return \Illuminate\Http\Response
     */
    public function destroy(infobloks $infoblok)
    {
        $infoblok->delete(); //  update(['is_remove' => 1]);
        return redirect()->route('admin.infobloks.index');
    }
}
