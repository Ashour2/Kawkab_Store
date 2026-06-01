<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images=Image::orderBy('id', 'desc')
        ->paginate(10);
        return response()->view('cms.image.index', compact('images'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status' , 'active')->get();
        return response()->view('cms.image.create',compact('categories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'path' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ], [
            'path.required' => 'الصورة مطلوبة',
            'path.image' => 'الملف يجب أن يكون صورة صالحة',
            'path.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp',
            'path.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
            'category_id.required' => 'التصنيف مطلوب',
            'category_id.exists' => 'التصنيف المحدد غير موجود',
        ]);

        if (!$validator->fails()) {
            $images = new Image();
            $images->description = $request->input('description');
            $images->category_id = $request->input('category_id');

            if (request()->hasFile('path')) {

                $image = $request->file('path');

                $imageName = time() . 'path.' . $image->getClientOriginalExtension();

                $image->move('storage/images/image', $imageName);

                $images->path = $imageName;
            }

            $isSaved = $images->save();
            return ['redirect' => route('images.index')];
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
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
        $image = Image::findOrFail($id);

        if ($image->path) {
            $filePath = public_path('storage/images/image/' . $image->path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $isDeleted = $image->delete();

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف الصورة بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
