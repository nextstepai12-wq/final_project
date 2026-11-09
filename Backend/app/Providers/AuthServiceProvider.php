<?php

namespace App\Providers;

use App\Models\CenterCourse;
use App\Models\CenterCertificate;
use App\Models\CenterDiscount;
use App\Models\CenterQualification;
use App\Models\CenterReview;
use App\Models\CenterSupportTicket;
use App\Policies\Center\CertificatePolicy;
use App\Policies\Center\CoursePolicy;
use App\Policies\Center\DiscountPolicy;
use App\Policies\Center\QualificationPolicy;
use App\Policies\Center\ReviewPolicy;
use App\Policies\Center\SupportTicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Policies\CenterPolicy;
use App\Models\Center;

/** مزود سياسات الوصول لموارد المركز. */
class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(CenterCourse::class, CoursePolicy::class);
        Gate::policy(CenterCertificate::class, CertificatePolicy::class);
        Gate::policy(CenterDiscount::class, DiscountPolicy::class);
        Gate::policy(CenterQualification::class, QualificationPolicy::class);
        Gate::policy(CenterReview::class, ReviewPolicy::class);
        Gate::policy(CenterSupportTicket::class, SupportTicketPolicy::class);
        Gate::policy(Center::class, CenterPolicy::class);
    }
}
