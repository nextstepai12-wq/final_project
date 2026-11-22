<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserManagementController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role', 'all');

        $query = User::latest();

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        $users = $query->paginate(20)->withQueryString();

        $roleCounts = [
            'all'               => User::count(),
            'student'           => User::where('role', 'student')->count(),
            'center'            => User::whereIn('role', ['center', 'center_admin'])->count(),
            'university'        => User::where('role', 'university')->count(),
            'scholarship_admin' => User::where('role', 'scholarship_admin')->count(),
            'admin'             => User::where('role', 'admin')->count(),
        ];

        return view('admin.admin-user-management', compact('users', 'roleCounts', 'role'));
    }
}