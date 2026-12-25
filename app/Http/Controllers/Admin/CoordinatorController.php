<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coordinator;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class CoordinatorController extends Controller
{
    // عرض المنسقين والإحصائيات
    public function index()
    {
        $coordinators = Coordinator::with([
    'user',
    'department.batches'
])->latest('id')->get();
        $departments = Department::with('coordinator')
            ->orderBy('name')
            ->get();

        $totalCoordinators = $coordinators->count();

        $activeCoordinators = $coordinators
            ->filter(fn ($coordinator) =>
                $coordinator->user?->is_active
            )->count();

        $inactiveCoordinators =
            $totalCoordinators - $activeCoordinators;

        $availableDepartments = $departments
            ->whereNull('coordinator')
            ->count();

        return view('admin.coordinators', [
            'dashboardRole' => 'admin',
            'coordinators' => $coordinators,
            'departments' => $departments,
            'totalCoordinators' => $totalCoordinators,
            'activeCoordinators' => $activeCoordinators,
            'inactiveCoordinators' => $inactiveCoordinators,
            'availableDepartments' => $availableDepartments,
        ]);
    }


    // إنشاء حساب منسق جديد
    public function store(Request $request)
    {
        $validated = $this->validateCoordinator($request);

        try {

            DB::transaction(function () use ($validated) {

                $user = new User();

                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'] ?? null;
                $user->password = $validated['password'];
                $user->role = 'coordinator';
                $user->is_active = true;

                $user->save();

                Coordinator::create([
                    'user_id' => $user->id,
                    'department_id' =>
                        $validated['department_id'],
                ]);
            });

        } catch (QueryException $exception) {

            $this->handleDatabaseException($exception);
        }

        return redirect()
            ->route('admin.coordinators')
            ->with('success', 'تم إنشاء حساب المنسق بنجاح.');
    }


    // تعديل بيانات المنسق
    public function update(
        Request $request,
        Coordinator $coordinator
    ) {
        $validated = $this->validateCoordinator(
            $request,
            $coordinator
        );

        try {

            DB::transaction(function () use (
                $validated,
                $coordinator
            ) {

                $coordinator = Coordinator::query()
                    ->lockForUpdate()
                    ->findOrFail($coordinator->id);

                $user = $coordinator->user;

                $user->name = $validated['name'];
                $user->email = $validated['email'];
                $user->phone = $validated['phone'] ?? null;

                if (!empty($validated['password'])) {

                    $user->password =
                        $validated['password'];
                }

                $user->save();

                if ($user->is_active) {

                    if (empty($validated['department_id'])) {

                        throw ValidationException::withMessages([
                            'department_id' =>
                                'يجب اختيار قسم للمنسق النشط.',
                        ]);
                    }

                    $coordinator->department_id =
                        $validated['department_id'];

                } else {

                    $coordinator->department_id = null;
                }

                $coordinator->save();
            });

        } catch (QueryException $exception) {

            $this->handleDatabaseException($exception);
        }

        return redirect()
            ->route('admin.coordinators')
            ->with('success', 'تم تعديل بيانات المنسق بنجاح.');
    }


    // تعطيل الحساب وتحرير القسم
    public function deactivate(Coordinator $coordinator)
    {
        DB::transaction(function () use ($coordinator) {

            $coordinator = Coordinator::query()
                ->lockForUpdate()
                ->findOrFail($coordinator->id);

            $user = $coordinator->user;

            $user->is_active = false;
            $user->save();

            $coordinator->department_id = null;
            $coordinator->save();

            // إنهاء الجلسات الحالية للمستخدم
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();
        });

        return redirect()
            ->route('admin.coordinators')
            ->with(
                'success',
                'تم تعطيل حساب المنسق وتحرير القسم بنجاح.'
            );
    }


    // إعادة تفعيل الحساب وتعيين قسم متاح
    public function activate(
        Request $request,
        Coordinator $coordinator
    ) {
        $validated = $request->validate([
            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
                Rule::unique(
                    'coordinators',
                    'department_id'
                )->ignore($coordinator->id),
            ],
        ], [
            'department_id.required' =>
                'يجب اختيار القسم الأكاديمي.',
            'department_id.integer' =>
                'القسم الأكاديمي غير صالح.',
            'department_id.exists' =>
                'القسم الأكاديمي غير موجود.',
            'department_id.unique' =>
                'هذا القسم مرتبط بمنسق آخر.',
        ]);

        try {

            DB::transaction(function () use (
                $validated,
                $coordinator
            ) {

                $coordinator = Coordinator::query()
                    ->lockForUpdate()
                    ->findOrFail($coordinator->id);

                if ($coordinator->user->is_active) {

                    throw ValidationException::withMessages([
                        'department_id' =>
                            'حساب المنسق نشط بالفعل.',
                    ]);
                }

                $coordinator->department_id =
                    $validated['department_id'];

                $coordinator->save();

                $user = $coordinator->user;

                $user->is_active = true;
                $user->save();
            });

        } catch (QueryException $exception) {

            $this->handleDatabaseException($exception);
        }

        return redirect()
            ->route('admin.coordinators')
            ->with('success', 'تم إعادة تفعيل حساب المنسق بنجاح.');
    }


    // التحقق من البيانات
    private function validateCoordinator(
        Request $request,
        ?Coordinator $coordinator = null
    ): array {

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $emailRule = Rule::unique('users', 'email');

        $departmentRule = Rule::unique(
            'coordinators',
            'department_id'
        );

        if ($coordinator) {

            $emailRule->ignore($coordinator->user_id);

            $departmentRule->ignore($coordinator->id);
        }

        $requiresDepartment =
            !$coordinator || $coordinator->user->is_active;

        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                $emailRule,
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'password' => [
                $coordinator ? 'nullable' : 'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],

            'department_id' => [
                'bail',
                $requiresDepartment
                    ? 'required'
                    : 'nullable',
                'integer',
                'exists:departments,id',
                $departmentRule,
            ],

        ], [

            'name.required' =>
                'يجب إدخال الاسم الكامل.',

            'name.max' =>
                'الاسم طويل جداً.',

            'email.required' =>
                'يجب إدخال البريد الإلكتروني.',

            'email.email' =>
                'البريد الإلكتروني غير صالح.',

            'email.unique' =>
                'البريد الإلكتروني مستخدم مسبقاً.',

            'phone.max' =>
                'رقم الهاتف طويل جداً.',

            'password.required' =>
                'يجب إدخال كلمة المرور.',

            'password.min' =>
                'كلمة المرور يجب ألا تقل عن 8 أحرف.',

            'password.max' =>
                'كلمة المرور طويلة جداً.',

            'password.confirmed' =>
                'كلمتا المرور غير متطابقتين.',

            'department_id.required' =>
                'يجب اختيار القسم الأكاديمي.',

            'department_id.integer' =>
                'القسم الأكاديمي غير صالح.',

            'department_id.exists' =>
                'القسم الأكاديمي غير موجود.',

            'department_id.unique' =>
                'هذا القسم مرتبط بمنسق آخر.',

        ]);
    }


    // معالجة تعارض قيود قاعدة البيانات
    private function handleDatabaseException(
        QueryException $exception
    ): void {

        if ((string) $exception->getCode() === '23505') {

            throw ValidationException::withMessages([
                'email' =>
                    'البريد الإلكتروني أو القسم مستخدم مسبقاً.',
            ]);
        }

        if ((string) $exception->getCode() === '23503') {

            throw ValidationException::withMessages([
                'department_id' =>
                    'السجل المرتبط لم يعد متاحاً.',
            ]);
        }

        throw $exception;
    }
}
