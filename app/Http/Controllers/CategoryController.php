<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Category::orderBy('id', 'desc')
        ->where('name', 'like', '%' . $search . '%')
        ->paginate(10);

        return response()->view('cms.category.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'name' => 'required|string',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
        ], [
            'name.required'=>'اسم التصنيف مطلوب',
            'status.required'=>'حالة التصنيف مطلوب',
            'status.in'=>'حالة التصنيف غير صالحة',
        ]);

        if (!$validator->fails()) {
            $categories = new Category();
            $categories->name = $request->input('name');
            $categories->status = $request->input('status');
            $categories->description = $request->input('description');

            $isSaved = $categories->save();
            session()->flash('success', 'تم انشاء تصنيف جديد بنجاح !');
                    return redirect()->back();
        } else {
            session()->flash('error', $validator->getMessageBag()->first());
                    return redirect()->back();

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $isDeleted = (bool) Category::destroy($id);

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف التصنيف بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
