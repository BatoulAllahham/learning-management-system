<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsService
{

    public function teacherCourseStatistics($request)
    {

        $teacherId = auth()->user()->id;
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        $courses = Course::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total_courses')
        )
            ->where('teacher_id', $teacherId)
            ->whereYear('created_at', $year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();


        $currentMonthCourses = $courses->firstWhere('month', $currentMonth)?->total_courses ?? 0;
        $previousMonthCourses = $courses->firstWhere('month', $previousMonth)?->total_courses ?? 0;


        if ($previousMonthCourses > 0) {
            $changePercentage = (($currentMonthCourses - $previousMonthCourses) / $previousMonthCourses) * 100;
        } else {
            $changePercentage = $currentMonthCourses > 0 ? 100 : 0;
        }

        return [
            'data' => [
                'year' => $year,
                'statistics' => $courses,
                'courses_in_this_year' => $courses->sum('total_courses'),
                'total_courses' =>auth()->user()->courses()->count(),
                'current_month_courses' => $currentMonthCourses,
                'previous_month_courses' => $previousMonthCourses,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get courses statistics successfully',
            'status' => 200
        ];
    }



    public function teacherEarningsStatistics($request)
    {
        $teacherId = auth()->user()->id;
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;


        $earnings = Subscription::select(
            DB::raw('MONTH(subscribed_at) as month'),
            DB::raw('SUM(teacher_earning) as total_earning')
        )
            ->whereYear('subscribed_at', $year)
            ->whereHas('course', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->groupBy(DB::raw('MONTH(subscribed_at)'))
            ->orderBy(DB::raw('MONTH(subscribed_at)'))
            ->get();


        $currentMonthEarning = $earnings->firstWhere('month', $currentMonth)?->total_earning ?? 0;
        $previousMonthEarning = $earnings->firstWhere('month', $previousMonth)?->total_earning ?? 0;


        if ($previousMonthEarning > 0) {
            $changePercentage = (($currentMonthEarning - $previousMonthEarning) / $previousMonthEarning) * 100;
        } else {
            $changePercentage = $currentMonthEarning > 0 ? 100 : 0;
        }

        $totalErning = Subscription::whereHas('course', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })->sum('teacher_earning');

        return [
            'data' => [
                'year' => $year,
                'statistics' => $earnings,
                'total_earning_in_this_year' => round($earnings->sum('total_earning'), 2),
                'total_earning' => round($totalErning, 2),
                'current_month_earning' => round($currentMonthEarning, 2),
                'previous_month_earning' => round($previousMonthEarning, 2),
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get earnings statistics successfully',
            'status' => 200
        ];
    }



    public function teacherLessonStatistics($request)
    {
        $teacherId = auth()->user()->id;
        $year = $request->year ? $request->year : Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;

        $lessons = Lesson::select(
            DB::raw('MONTH(lessons.created_at) as month'),
            DB::raw('COUNT(*) as total_lessons')
        )
            ->whereYear('lessons.created_at', $year)
            ->whereHas('course', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->groupBy(DB::raw('MONTH(lessons.created_at)'))
            ->orderBy(DB::raw('MONTH(lessons.created_at)'))
            ->get();

        $currentMonthLessons = $lessons->firstWhere('month', $currentMonth)?->total_lessons ?? 0;
        $previousMonthLessons = $lessons->firstWhere('month', $previousMonth)?->total_lessons ?? 0;

        if ($previousMonthLessons > 0) {
            $changePercentage = (($currentMonthLessons - $previousMonthLessons) / $previousMonthLessons) * 100;
        } else {
            $changePercentage = $currentMonthLessons > 0 ? 100 : 0;
        }

        $totalLessons = Lesson::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->count();

        return [
            'data' => [
                'year' => $year,
                'statistics' => $lessons,
                'total_lessons_in_this_year' => $lessons->sum('total_lessons'),
                'total_lessons' => $totalLessons,
                'current_month_lessons' => $currentMonthLessons,
                'previous_month_lessons' => $previousMonthLessons,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get lessons statistics successfully',
            'status' => 200
        ];
    }




    public function teacherFollowersStatistics($request)
    {
        $teacherId = auth()->id();
        $year = $request->year ?? Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $previousMonth = $currentMonth - 1;


        $followers = DB::table('follows')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total_followers')
            )
            ->where('followed_id', $teacherId)
            ->whereYear('created_at', $year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        $currentMonthFollowers = $followers->firstWhere('month', $currentMonth)?->total_followers ?? 0;
        $previousMonthFollowers = $followers->firstWhere('month', $previousMonth)?->total_followers ?? 0;

        if ($previousMonthFollowers > 0) {
            $changePercentage = (($currentMonthFollowers - $previousMonthFollowers) / $previousMonthFollowers) * 100;
        } else {
            $changePercentage = $currentMonthFollowers > 0 ? 100 : 0;
        }

        return [
            'data' => [
                'year' => $year,
                'statistics' => $followers,
                'total_followers_in_this_year' => round($followers->sum('total_followers'), 2),
                'total_followers' => DB::table('follows')->where('followed_id', $teacherId)->count(),
                'current_month_followers' => $currentMonthFollowers,
                'previous_month_followers' => $previousMonthFollowers,
                'change_percentage' => round($changePercentage, 2),
            ],
            'message' => 'get followers statistics successfully',
            'status' => 200
        ];
    }
}
