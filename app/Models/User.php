<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'display_name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Khai báo kiểu ép dữ liệu tự động
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Hàm kiểm tra nhanh: Người dùng có phải là Quản trị viên (Admin) không?
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Hàm kiểm tra linh hoạt: Người dùng có thuộc một trong các vai trò được
truyền vào hay không?
     * Sử dụng kỹ thuật variadic arguments (...$roles) của PHP
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
