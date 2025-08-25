<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Commentt;
use App\Models\Contact;
use App\Models\Image;
use App\Models\Slider;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $sliders = Slider::take(3)->get();
        $images = Image::orderBy('created_at', 'desc')->take(6)->get();
        $videos = Video::orderBy('created_at', 'desc')->take(3)->get();
        $categories = Category::where('status', 'active')->take(8)->get();
        return response()->view('news.index', compact('categories', 'sliders', 'images'));
    }

    public function allNews($id){

        $categories = Category::withCount('images')->findOrFail($id);
        $images = Image::where('category_id' , $id)->paginate(25);
        return response()->view('news.all-news' , compact('categories' , 'images'));
    }
    public function allVideos(){

        //$categories = Category::all();
        $videos = Video::paginate(25);
        return response()->view('news.all-videos' , compact('videos'));
    }

    public function detailes($id){


        //$commentts = Commentt::take(3)->get();

        $images = Image::findOrFail($id);
        //$authors = Author::find($id);
        return response()->view('news.newsdetailes' , compact('images'));
    }

    public function showContact(){

        return response()->view('news.contact');
    }

    public function storeContact(Request $request)
    {

        $validator = Validator($request->all(), [
            'name' => 'required',
            'phone' => 'required|custom_mobile',
            'email' => 'required',
            'message' => 'required',
        ], [
            'name.required' => 'الاسم مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'phone.custom_mobile' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'email.required' => 'الايميل مطلوب',
            'message.required' => 'لا يمكن ارسال رسالة فارغة ',
        ]);

        if (!$validator->fails()) {
            $contacts = new Contact();
            $contacts->name = $request->input('name');
            $contacts->phone = $request->input('phone');
            $contacts->email = $request->input('email');
            $contacts->message = $request->input('message');

            $isSaved = $contacts->save();
            return response()->json([
                'icon' => 'success',
                'title' => 'تم ارسال الطلب بنجاحs'
            ], 200);

        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);

        }
    }
    // public function storeComment(Request $request){

    //     $validator = Validator($request->all(), [
    //         'name' => 'required',
    //     ], []);

    //     if (!$validator->fails()) {
    //         $commentts = new Commentt();
    //         $commentts->name = $request->input('name');
    //         $commentts->article_id = $request->input('article_id');
    //         $commentts->author_id = $request->input('author_id');


    //         $isSaved = $commentts->save();
    //         return response()->json([
    //             'icon' => 'success',
    //             'title' => 'Comment created  Successfully'
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'icon' => 'error',
    //             'title' => $validator->getMessageBag()->first(),
    //         ], 400);
    //     }

    // }
}
