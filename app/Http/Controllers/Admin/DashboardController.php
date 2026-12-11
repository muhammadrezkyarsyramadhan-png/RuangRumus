<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\Slide;
use App\Models\Subject;
use App\Models\Subtopic;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahKelas' => SchoolClass::count(),
            'jumlahMateri' => Subject::count(),
            'jumlahSubmateri' => Subtopic::count(),
            'jumlahSlide' => Slide::count(),
            'jumlahSoal' => Quiz::count(),
        ]);
    }
}
