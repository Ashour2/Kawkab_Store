<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sliders = Slider::orderBy('id', 'desc')->paginate(10);

        return response()->view('cms.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response()->view('cms.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'عنوان السلايدر مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة صالحة',
            'image.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
        ]);

        if (!$validator->fails()) {
            $sliders = new Slider();
            $sliders->title = $request->input('title');
            $sliders->description = $request->input('description');

            if (request()->hasFile('image')) {

                $image = $request->file('image');

                $imageName = time() . 'image.' . $image->getClientOriginalExtension();

                $image->move('storage/images/slider', $imageName);
                // $image->storeAs('storage/images/admin', $imageName);

                $sliders->image = $imageName;
            }

            $isSaved = $sliders->save();
            return response()->json([
                'icon' => 'success',
                'title' => 'Created is Successfully'
            ], 200);
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $sliders  = Slider::findOrFail($id);
        return response()->view('cms.slider.edit', compact('sliders'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator($request->all(), [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'عنوان السلايدر مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة صالحة',
            'image.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $sliders = Slider::findOrFail($id);
        $sliders->title = $request->get('title');
        $sliders->description = $request->get('description');

        if ($request->hasFile('image')) {
            // Remove the previous image if present.
            if ($sliders->image) {
                $oldPath = public_path('storage/images/slider/' . $sliders->image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $image = $request->file('image');
            $imageName = time() . 'image.' . $image->getClientOriginalExtension();
            $image->move('storage/images/slider', $imageName);

            $sliders->image = $imageName;
        }

        $sliders->save();

        return ['redirect' => route('sliders.index')];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        if ($slider->image) {
            $filePath = public_path('storage/images/slider/' . $slider->image);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $isDeleted = $slider->delete();

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف السلايدر بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
