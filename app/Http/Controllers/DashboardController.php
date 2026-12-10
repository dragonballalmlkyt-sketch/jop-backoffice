<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->where('role', 'job-seeker')->count();

        $ApplicationCount = JobApplication::whereNotNull('deleted_at')->count();

        $vacancyCount = JobVacancy::whereNull('deleted_at')->count();

        $mostApplicationsVacancy = JobVacancy::withCount('jobApplications as applications_count')
            ->whereNull('deleted_at')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get();


        $conversionRate = JobVacancy::withCount('jobApplications as applications_count')
            ->whereNull('deleted_at')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get()
            ->map(function ($job) {
                $job->conversion_rate = $job->viewed_count > 0 ? round($job->applications_count / $job->viewed_count * 100 , 2): 0;
                return $job;
            });



        return view('dashboard.index', compact('activeUsers', 'ApplicationCount', 'vacancyCount', 'mostApplicationsVacancy', 'conversionRate'));
    }
}
