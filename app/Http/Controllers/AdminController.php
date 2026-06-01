<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins=Admin::orderBy('id', 'desc')
        ->paginate(10);
        return response()->view('cms.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return response()->view('cms.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validator = Validator($request->all(), [
        //     'first_name'=>'required',
        //     'last_name'=>'required',
        //     'mobile'=>'required',
        //     'password'=>'required',
        //     'email'=>'required',
        // ],[
        //     'first_name.required'=>'الاسم الاول مطلوب',
        //     'last_name.required'=>'اسم العائلة مطلوب',
        //     'mobile.required'=>' رقم الهاتف مطلوب',
        //     'password.required'=>'  كلمة المرور مطلوب',
        //     'email.required'=>'   الايميل مطلوب',
        // ]);
        $validator = Validator($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'mobile' => 'required|custom_mobile', // استخدم القاعدة المخصصة هنا
            'password' => 'required',
            'email' => 'required',
        ], [
            'first_name.required' => 'الاسم الأول مطلوب',
            'last_name.required' => 'اسم العائلة مطلوب',
            'mobile.required' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'mobile.custom_mobile' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'password.required' => 'كلمة المرور مطلوبة',
            'email.required' => 'البريد الإلكتروني مطلوب',
        ]);


        if (!$validator->fails()) {

            $admins = new Admin();
            $admins->email = $request->get('email');
            $admins->password = Hash::make($request->get('password'));

            $isSaved = $admins->save();
            if($isSaved){
                $users = new User();

                if (request()->hasFile('image')) {

                    $image = $request->file('image');

                    $imageName = time() . 'image.' . $image->getClientOriginalExtension();

                    $image->move('storage/images/admin', $imageName);
                    // $image->storeAs('storage/images/admin', $imageName);

                    $users->image = $imageName;
                }
                // $roles=Role::findOrFail($request->get('role_id'));
                // $admins->assignRole($roles->name);

                $users->first_name = $request->get('first_name');
                $users->last_name = $request->get('last_name');
                $users->mobile = $request->get('mobile');
                $users->date = $request->get('date');
                $users->actor()->associate($admins);
                $isSaved = $users->save();

                return response()->json([
                    'icon' => 'success' ,
                    'title' => "تم انشاء مشرف جديد بنجاح",
                ] , 200);

            }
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
        $admins = Admin::find($id);
        return response()->view('cms.admin.show', compact('admins'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admins = Admin::findOrFail($id);
        return response()->view('cms.admin.edit',compact('admins'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'mobile' => 'required|custom_mobile', // استخدم القاعدة المخصصة هنا
            // 'password' => 'required',
            'email' => 'required',
        ], [
            'first_name.required' => 'الاسم الأول مطلوب',
            'last_name.required' => 'اسم العائلة مطلوب',
            'mobile.required' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'mobile.custom_mobile' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            // 'password.required' => 'كلمة المرور مطلوبة',
            'email.required' => 'البريد الإلكتروني مطلوب',
        ]);

        if(! $validator->fails()){

            $admins = Admin::findOrFail($id);
            $admins->email = $request->get('email');

            $isUpdated = $admins->save();

            if($isUpdated){
                $users = $admins->user;

                if (request()->hasFile('image')) {

                    $image = $request->file('image');

                    $imageName = time() . 'image.' . $image->getClientOriginalExtension();

                    $image->move('storage/images/admin', $imageName);
                    // $image->storeAs('storage/images/admin', $imageName);

                    $users->image = $imageName;
                }

                $users->first_name = $request->get('first_name');
                $users->last_name = $request->get('last_name');
                $users->mobile = $request->get('mobile');
                $users->date = $request->get('date');
                $users->actor()->associate($admins);
                $isSaved = $users->save();

                return ['redirect' => route('admins.index')];

            }

        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::findOrFail($id);

        // Remove the avatar file before the related user record is deleted.
        $avatar = optional($admin->user)->image;
        if ($avatar) {
            $filePath = public_path('storage/images/admin/' . $avatar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        // The Admin model's deleting event removes the related user record.
        $isDeleted = $admin->delete();

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف المشرف بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
