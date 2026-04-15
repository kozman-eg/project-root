<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Repositories\UserRepository;
use App\Models\User;
use App\Exceptions\ValidationException;

class UserController
{
    public function __construct(
        private UserRepository $repository
    ) {}
    // src/Controllers/UserController.php

    public function store(Request $request): Response
    {
        // 1. إنشاء نسخة من الـ FormRequest المخصص
        $userRequest = new \App\Http\Requests\StoreUserRequest();

        // 2. تشغيل عملية التحقق
        // ذا فشل التحقق، سيتوقف الكود هنا ويرسل رد JSON بالأخطاء (بفضل Exception Handler)
        $userRequest->validate();

        // 3. إذا وصلنا هنا، يعني البيانات سليمة 100%
        $data = $userRequest->validated();

        $age = (int) $_POST['age'];

        $user = new User($data['name'], $age, $data['email']);
        $savedUser = $this->repository->create($user);

        return (new Response())->json([
            'message' => 'User created successfully',
            'user' => [
                'id' => $savedUser->id(),
                'name' => $savedUser->name(),
                'age' => $savedUser->age(),
                'email' => $savedUser->email(),
            ]
        ], 201);
    }
    public function show(Request $request, int $id): Response
    {
        $user = $this->repository->findById($id);

        if ($user === null) {
            // بدلاً من ValidationException، يفضل استخدام استثناء يعبر عن "عدم الوجود"
            throw new \App\Exceptions\NotFoundException("User with ID {$id} not found");
        }

        return (new Response())->json($user->toArray());
    }
}
