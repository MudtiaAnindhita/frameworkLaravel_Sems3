<?php
namespace App\Http\Controllers;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
class PegawaiController extends Controller
{
     public function index()
    {
        // Data pegawai (bisa juga ambil dari DB, ini contoh hardcode)
        $employee = [
            'employee_name' => 'Mudtia Anindhita',
            'birth_date'    => '2006-07-31',
            'position'      => 'Software Engineer',
            'skills'        => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Problem Solving'],
            'join_date'     => '2025-01-15',
            'salary'        => 7500000,
            'career_goal'   => 'Menjadi Web Developper di perusahaan teknologi besar',
        ];

       // Hitung usia
        $employee['age'] = Carbon::parse($employee['birth_date'])->age;

        // Hitung lama bekerja
        $workingDuration = Carbon::parse($employee['join_date'])->diffInDays(Carbon::now());
        $employee['working_duration'] = $workingDuration;

        // Status berdasarkan durasi
        if ($workingDuration < 730) {
            $employee['status'] = "Masih pegawai baru, tingkatkan pengalaman kerja!";
        } else {
            $employee['status'] = "Sudah senior, jadilah teladan bagi rekan kerja!";
        }

        unset($employee['birth_date']);

        return view('pegawai', compact('employee'));
    }
}
