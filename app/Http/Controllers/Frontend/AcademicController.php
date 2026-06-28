<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AcademicFile;
use App\Models\AcademicCalendar;
use App\Models\Profile;
use Illuminate\View\View;
class AcademicController extends Controller
{
    // Menampilkan jadwal perkuliahan (AcademicFile tipe 'jadwal')
    public function schedule()
    {
        $schedules = AcademicFile::active()->jadwal()->orderBy('created_at', 'desc')->get();
        return view('frontend.academic.schedule', compact('schedules'));
    }
 public function akademik(): View
    {
        $akademik = Profile::getByType(Profile::TYPE_AKADEMIK);

        
        return view('frontend.academic.akademik', compact('akademik'));

    }
    // Menampilkan kalender akademik (bisa dari AcademicCalendar atau AcademicFile tipe 'kalender')
    public function calendar()
{
    // Mengambil data kalender dari AcademicFile
    $calendars = AcademicFile::active()->kalender()->orderBy('created_at', 'desc')->get();

    return view('frontend.academic.calendar', compact('calendars'));
}

}
