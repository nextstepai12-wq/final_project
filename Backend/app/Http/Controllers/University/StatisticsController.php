<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;

class StatisticsController extends Controller
{
    /**
     * صفحة إحصائيات الجامعة
     */
    public function index()
    {
        return view('university.statistics');
    }
}
