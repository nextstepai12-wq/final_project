<?php
namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RolesPermissionsController extends Controller
{
    public function index()
    {
        // مؤقتًا حتى يصير عندك جدول/موديل حقيقي للصلاحيات
        $roles = [
            'admin' => [
                'permissions' => [
                    'students_view' => true,
                    'majors_manage' => true,
                    'notifications_manage' => true,
                    'team_manage' => true,
                    'billing_manage' => true,
                ],
            ],
            'editor' => [
                'permissions' => [
                    'students_view' => true,
                    'majors_manage' => true,
                    'notifications_manage' => true,
                    'team_manage' => false,
                    'billing_manage' => false,
                ],
            ],
        ];

        return response()->json(['data' => ['roles' => $roles]]);
    }

    public function update(Request $request, $role)
    {
        $validated = $request->validate([
            'permissions' => 'required|array',
        ]);

        // هون لازم تخزّني الصلاحيات فعليًا (جدول roles_permissions مثلاً)
        // مؤقتًا منرجع نجاح بس

        return response()->json([
            'message' => 'تم حفظ الصلاحيات بنجاح',
        ]);
    }
}
