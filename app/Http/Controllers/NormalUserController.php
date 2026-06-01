<?php

namespace App\Http\Controllers;

use App\Models\NormalUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class NormalUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $normalUsers=NormalUser::orderBy('id', 'desc')
        ->paginate(10);
        return response()->view('cms.normalUser.index', compact('normalUsers'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->view('cms.normalUser.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
                $validator = Validator($request->all(), [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'mobile' => 'required|custom_mobile', // استخدم القاعدة المخصصة هنا
                'password' => 'required|string|min:8',
                'email' => 'required|email|unique:normal_users,email',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ], [
                'first_name.required' => 'الاسم الأول مطلوب',
                'last_name.required' => 'اسم العائلة مطلوب',
                'mobile.required' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
                'mobile.custom_mobile' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
                'password.required' => 'كلمة المرور مطلوبة',
                'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
                'email.unique' => 'البريد الإلكتروني مستخدم من قبل',
                'image.image' => 'الملف يجب أن يكون صورة صالحة',
                'image.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp',
                'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
            ]);


            if (!$validator->fails()) {

                $normalUsers = new NormalUser();
                $normalUsers->email = $request->get('email');
                $normalUsers->password = Hash::make($request->get('password'));

                $isSaved = $normalUsers->save();
                if($isSaved){
                    $users = new User();

                    if (request()->hasFile('image')) {

                        $image = $request->file('image');

                        $imageName = time() . 'image.' . $image->getClientOriginalExtension();

                        $image->move('storage/images/normalUser', $imageName);
                        // $image->storeAs('storage/images/admin', $imageName);

                        $users->image = $imageName;
                    }
                    // $roles=Role::findOrFail($request->get('role_id'));
                    // $admins->assignRole($roles->name);

                    $users->first_name = $request->get('first_name');
                    $users->last_name = $request->get('last_name');
                    $users->mobile = $request->get('mobile');
                    $users->date = $request->get('date');
                    $users->actor()->associate($normalUsers);
                    $isSaved = $users->save();

                    return response()->json([
                        'icon' => 'success' ,
                        'title' => "تم انشاء مستخدم جديد بنجاح",
                    ] , 200);

                }
            } else {
                return response()->json([
                    'icon' => 'error',
                    'title' => $validator->getMessageBag()->first(),
                ], 400);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $normalUsers = NormalUser::find($id);
        return response()->view('cms.normalUser.show', compact('normalUsers'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $normalUsers = NormalUser::findOrFail($id);
        return response()->view('cms.normalUser.edit',compact('normalUsers'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator($request->all(), [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'mobile' => 'required|custom_mobile', // استخدم القاعدة المخصصة هنا
            'email' => 'required|email|unique:normal_users,email,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'first_name.required' => 'الاسم الأول مطلوب',
            'last_name.required' => 'اسم العائلة مطلوب',
            'mobile.required' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'mobile.custom_mobile' => 'رقم الهاتف مطلوب ويجب أن يبدأ بـ 05 ويحتوي على 10 أحرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'البريد الإلكتروني مستخدم من قبل',
            'image.image' => 'الملف يجب أن يكون صورة صالحة',
            'image.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
        ]);

        if(! $validator->fails()){

            $normalUsers = NormalUser::findOrFail($id);
            $normalUsers->email = $request->get('email');

            $isUpdated = $normalUsers->save();

            if($isUpdated){
                $users = $normalUsers->user;

                if (request()->hasFile('image')) {

                    $image = $request->file('image');

                    $imageName = time() . 'image.' . $image->getClientOriginalExtension();

                    $image->move('storage/images/normalUser', $imageName);
                    // $image->storeAs('storage/images/admin', $imageName);

                    $users->image = $imageName;
                }

                $users->first_name = $request->get('first_name');
                $users->last_name = $request->get('last_name');
                $users->mobile = $request->get('mobile');
                $users->date = $request->get('date');
                $users->actor()->associate($normalUsers);
                $isSaved = $users->save();

                return ['redirect' => route('normalUsers.index')];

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
        $normalUser = NormalUser::findOrFail($id);

        // Remove the avatar file before the related user record is deleted.
        $avatar = optional($normalUser->user)->image;
        if ($avatar) {
            $filePath = public_path('storage/images/normalUser/' . $avatar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        // The NormalUser model's deleting event removes the related user record.
        $isDeleted = $normalUser->delete();

        return response()->json([
            'icon' => $isDeleted ? 'success' : 'error',
            'title' => $isDeleted ? 'تم حذف المستخدم بنجاح' : 'فشل الحذف',
        ], $isDeleted ? 200 : 400);
    }
}
