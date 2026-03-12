<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard Admin',
            'aspirasi' => Aspirasi::with(['siswa.user', 'kategori'])->latest('id')->paginate(5),
            'total_aspirasi' => Aspirasi::count(),
            'aspirasi_menunggu' => Aspirasi::where('status', 'menunggu')->count(),
            'aspirasi_diproses' => Aspirasi::where('status', 'diproses')->count(),
            'aspirasi_selesai' => Aspirasi::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', $data);
    }
}
