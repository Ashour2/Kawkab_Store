<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videos=Video::orderBy('id', 'desc')
        ->paginate(10);
        return response()->view('cms.video.index', compact('videos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status' , 'active')->get();
        return response()->view('cms.video.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'path' => 'required|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ], [
            'path.required' => 'ملف الفيديو مطلوب',
            'path.file' => 'يجب رفع ملف صالح',
            'path.mimetypes' => 'صيغة الفيديو يجب أن تكون mp4 أو webm أو ogg أو mov',
            'path.max' => 'حجم الفيديو يجب ألا يتجاوز 50 ميجابايت',
            'category_id.required' => 'التصنيف مطلوب',
            'category_id.exists' => 'التصنيف المحدد غير موجود',
        ]);

        if (!$validator->fails()) {
            $videos = new Video();
            $videos->description = $request->input('description');
            $videos->category_id = $request->input('category_id');

            if (request()->hasFile('path')) {

                $video = $request->file('path');

                $videoName = time() . 'path.' . $video->getClientOriginalExtension();

                $video->move('storage/videos/video', $videoName);

                $videos->path = $videoName;
            }

            $isSaved = $videos->save();
            return ['redirect' => route('videos.index')];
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
        $video = Video::findOrFail($id);

        if ($video->path) {
            $filePath = public_path('storage/videos/video/' . $video->path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $isDeleted = $video->delete();

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف الفيديو بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
