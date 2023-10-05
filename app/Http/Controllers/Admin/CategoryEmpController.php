<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryEmpRequest;
use App\Models\CategoryEmp;
use Illuminate\Http\Request;

class CategoryEmpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $category = CategoryEmp::query()->active()->paginate(15);
        return view('admin.category-emp.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category-emp.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryEmpRequest $request)
    {
        CategoryEmp::create($request->all());
        return redirect()->route('admin.category-emp.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CategoryEmp  $categoryEmp
     * @return \Illuminate\Http\Response
     */
    public function show(CategoryEmp $category_emp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CategoryEmp  $categoryEmp
     * @return \Illuminate\Http\Response
     */
    public function edit(CategoryEmp $category_emp)
    {
        return view('admin.category-emp.edit', compact('category_emp'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CategoryEmp  $categoryEmp
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryEmpRequest $request, CategoryEmp $category_emp)
    {
        $category_emp->update($request->all());
        return redirect()->route('admin.category-emp.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CategoryEmp  $categoryEmp
     * @return \Illuminate\Http\Response
     */
    public function destroy(CategoryEmp $category_emp)
    {
        /*if (Auth::user()->id == 1) {
            $category->delete();
        } else {*/
        $category_emp->update(['is_remove' => 1]);
        //}
        return redirect()->route('admin.category-emp.index');
    }
}
