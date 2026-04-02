<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($qb) use ($q) {
                $qb->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%');
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'is_admin' => 'nullable|boolean',
            'is_blocked' => 'nullable|boolean',
        ]);

        // Không cho tự khóa chính mình
        if (Auth::id() === $user->id && $request->boolean('is_blocked')) {
            return redirect()->route('admin.users.edit', $user->id)->with('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_admin' => $request->boolean('is_admin'),
            'is_blocked' => $request->boolean('is_blocked'),
        ]);

        return redirect()->route('admin.users.edit', $user->id)->with('success', 'Đã cập nhật người dùng.');
    }
}

