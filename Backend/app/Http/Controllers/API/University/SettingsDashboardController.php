<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Major;
use App\Models\OrganizationMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsDashboardController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // نفس شروط الوصول الموجودة في Web Controller.
        $canAccess =
            $user &&
            (
                $user->hasPermission('manage-general-settings') ||
                $user->hasPermission('manage-academic-content') ||
                $user->hasPermission('manage-team')
            );

        if (!$canAccess) {
            return response()->json([
                'success' => false,
                'message' => 'ليس لديك صلاحية للوصول إلى لوحة الإعدادات.',
            ], 403);
        }

        [$university] = $this->institution();

        // عدد تخصصات الجامعة.
        $majorsCount = Major::whereHas(
            'deanship',
            fn ($query) => $query->where(
                'university_id',
                $university->id
            )
        )->count();

        // عدد أعضاء الفريق الفعّالين.
        $activeTeamMembers = OrganizationMember::query()
            ->where('organization_type', 'university')
            ->where('organization_id', $university->id)
            ->where('status', 'active')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'university' => [
                    'id' => $university->id,
                    'name' => $university->name,
                    'logo_url' => $university->logo_url,
                    'cover_url' => $university->cover_url,
                    'location' => $university->location,
                    'description' => $university->description,
                    'website_url' => $university->website_url,
                    'phone' => $university->phone,
                    'email' => $university->email,
                    'type' => $university->type,
                ],
                'stats' => [
                    'majors_count' => $majorsCount,
                    'active_team_members' => $activeTeamMembers,
                ],
                'publication_status_available' => false,
            ],
        ]);
    }
}
