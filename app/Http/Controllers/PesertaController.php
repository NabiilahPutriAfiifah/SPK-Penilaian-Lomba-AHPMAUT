<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Event;
use App\Models\Lomba;
use App\Models\PendaftaranPeserta;
use App\Models\PengumpulanBerkas;
use App\Models\PenilaianJuri;
use App\Models\User;

class PesertaController extends Controller
{

    public function DaftarLomba($id)
{
    $event = Event::findOrFail($id);
    $user = Auth::user(); // Ambil user yang sedang login

    $lombas = Lomba::where('id_event', $id)->get();

    // Cek apakah user sudah terdaftar dalam event ini
    $pendaftaran = PendaftaranPeserta::where('id_user', $user->id)
                    ->where('id_event', $id)
                    ->get()
                    ->keyBy('id_lomba'); // Gunakan keyBy agar lebih mudah diakses di Blade

    return view('peserta.daftar-lomba', compact('event', 'lombas', 'pendaftaran', 'user'));
}



    public function Pendaftaran()
    {
        return view('peserta.pendaftaran-peserta'); 
    }

    public function createPendaftaran($id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
        // dd($lomba);
        // Ambil user yang sedang login
        $user = Auth::user();
        // Ambil semua lomba yang terkait dengan event yang dipilih
        // $lombas = Lomba::where('id_event', $id_event)->get();
        // dd($id_event, $id_lomba);

        return view('peserta.pendaftaran-peserta', compact('event',  'lomba', 'user'));
    }
    
        public function storePendaftaran(Request $request)
    {
        $validatedData = $request->validate([
            'id_event' => 'required|exists:events,id',
            'id_lomba' => 'required|exists:lombas,id_lomba',
            'nama_tim' => 'required|string|max:255',
            'email_ketua' => 'required|email|max:255',
            'institusi' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'no_telp_ketua' => 'required|string|max:15',
            'jumlah_tim' => 'required|integer|min:1',
            'anggota_tim' => 'required|array',
            'anggota_tim.*.nama' => 'required|string|max:255',
            'anggota_tim.*.nim' => 'required|string|max:50',
            'email_anggota' => 'required|array',
            'email_anggota.*' => 'required|email|max:255',
            'foto_anggota' => 'required|array',
            'foto_anggota.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'lomba_diikuti' => 'required|string|max:255',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Ambil user yang sedang login
        $user = Auth::user(); 
        if (!$user) {
            return redirect()->back()->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Simpan foto anggota
        $fotoPaths = [];
        foreach ($request->file('foto_anggota') as $key => $foto) {
            $fotoPaths[$key] = $foto->store('foto_anggota', 'public');
        }

        // Simpan bukti transfer
        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        // Simpan ke database
        PendaftaranPeserta::create([
            'id_user' => $user->id,
            'id_event' => $validatedData['id_event'],
            'id_lomba' => $validatedData['id_lomba'],
            'nama_tim' => $validatedData['nama_tim'],
            'email_ketua' => $validatedData['email_ketua'],
            'status' => $validatedData['status'],
            'institusi' => $validatedData['institusi'],
            'no_telp_ketua' => $validatedData['no_telp_ketua'],
            'jumlah_tim' => $validatedData['jumlah_tim'],
            'anggota_tim' => json_encode($validatedData['anggota_tim']),
            'email_anggota' => json_encode($validatedData['email_anggota']),
            'foto_anggota' => json_encode($fotoPaths),
            'lomba_diikuti' => $validatedData['lomba_diikuti'],
            'bukti_transfer' => $buktiPath,
        ]);

        return redirect()->route('daftar-lomba/DaftarLomba', [
            'id' => $validatedData['id_event']
        ])->with('success', 'Pendaftaran berhasil!');
    }

    

    // public function StorePengumpulan(Request $request)
    // {
    //     // dd($request->all()); // Debugging untuk melihat input form sebelum diproses
    //     Log::info('Data masuk ke StorePengumpulan', $request->all()); // Debugging log

    //     dd($request->all()); // Cek apakah data masuk ke controller

        
    //     $request->validate([
    //         'id_event' => 'required|exists:events,id',
    //         'id_lomba' => 'required|exists:lombas,id_lomba',
    //         'nama_tim' => 'required|string|max:255',
    //         'email_ketua' => 'required|email',
    //         'no_telp_ketua' => 'required|string|max:20',
    //         'institusi' => 'nullable|string|max:255',
    //         'lomba_diikuti' => 'required|string|max:255',
    //         'file_berkas_lomba' => 'required|array',
    //         'file_berkas_lomba.*' => 'file|mimes:pdf,doc,docx,zip|max:20480',

    //         'status' => 'nullable|string|max:50',
    //     ]);


    //     // Simpan file
    //     $filePaths = [];
    //     if ($request->hasFile('file_berkas_lomba')) {
    //         foreach ($request->file('file_berkas_lomba') as $file) {
    //             $path = $file->store('berkas_lomba', 'public');
    //             $filePaths[] = $path;
    //         }
    //     }

    //     // Simpan ke database
    //     PengumpulanBerkas::create([
    //         'id_event' => $request->id_event,
    //         'id_lomba' => $request->id_lomba,
    //         'nama_tim' => $request->nama_tim,
    //         'email_ketua' => $request->email_ketua,
    //         'no_telp_ketua' => $request->no_telp_ketua,
    //         'institusi' => $request->institusi,
    //         'lomba_diikuti' => $request->lomba_diikuti,
    //         'file_berkas_lomba' => json_encode($filePaths), // Simpan dalam bentuk JSON
    //         'status' => $request->status,
    //     ]);

    //     return redirect()->route('daftar-lomba/DaftarLomba', [
    //         'id' => $request['id_event']
    //     ])->with('success', 'Berkas berhasil dikumpulkan!');
    // }


    
//     public function StorePengumpulan(Request $request)
//     {
//         // Log::info('Data masuk ke StorePengumpulan', $request->all());
//         // Log::info('Jumlah file yang diterima:', ['count' => count($request->file('file_berkas_lomba'))]);

//         // Validasi
//         $validatedData = $request->validate([
//             'id_event' => 'required|exists:events,id',
//             'id_lomba' => 'required|exists:lombas,id_lomba',
//             'nama_tim' => 'required|string|max:255',
//             'email_ketua' => 'required|email',
//             'no_telp_ketua' => 'required|string|max:20',
//             'institusi' => 'nullable|string|max:255',
//             'lomba_diikuti' => 'required|string|max:255',
//             'file_berkas_lomba' => 'nullable|array',
//             'file_berkas_lomba.*' => 'file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:20480',
//             'status' => 'nullable|string|max:50',
//         ]);
    
//         // Log::info('Data berhasil divalidasi', $validatedData);
    
//         // **Simpan File**
//         // $filePaths = [];
//         // foreach ($request->file('file_berkas_lomba') as $key => $file) {
//         //     $filePaths[$key] = $file->store('file_berkas_lomba', 'public');
//         // }
//         $filePaths = [];

// if ($request->hasFile('file_berkas_lomba')) {
//     foreach ($request->file('file_berkas_lomba') as $key => $file) {
//         $filePaths[$key] = $file->store('file_berkas_lomba', 'public');
//     }
// }

//         // foreach ($request->file('file_berkas_lomba') as $file) {
//         //     $path = $file->store('berkas_lomba', 'public'); // Simpan ke storage
//         //     Log::info('File berhasil disimpan', ['path' => $path]);
//         //     $filePaths[] = $path;
//         // }
    
//         // **Simpan ke Database**
//         PengumpulanBerkas::create( [
//             'id_event' => $validatedData['id_event'],
//             'id_lomba' => $validatedData['id_lomba'],
//             'nama_tim' => $validatedData['nama_tim'],
//             'email_ketua' => $validatedData['email_ketua'],
//             'no_telp_ketua' => $validatedData['no_telp_ketua'],
//             'institusi' => $validatedData['institusi'],
//             'lomba_diikuti' => $validatedData['lomba_diikuti'],
//             'file_berkas_lomba' => json_encode($filePaths), // Ubah jadi JSON
//             'status' => $validatedData['status'],
//         ]);
        
//         // $data = [
//         //     'id_event' => $request->id_event,
//         //     'id_lomba' => $request->id_lomba,
//         //     'nama_tim' => $request->nama_tim,
//         //     'email_ketua' => $request->email_ketua,
//         //     'no_telp_ketua' => $request->no_telp_ketua,
//         //     'institusi' => $request->institusi,
//         //     'lomba_diikuti' => $request->lomba_diikuti,
//         //     'file_berkas_lomba' => json_encode($filePaths), // Ubah jadi JSON
//         //     'status' => $request->status,
//         // ];
    
//         // Log::info('Data sebelum insert ke database', $data);
    
//         // $inserted = PengumpulanBerkas::create($data);
    
//         // if ($inserted) {
//         //     Log::info('Data berhasil disimpan ke database');
//         // } else {
//         //     Log::error('Data gagal disimpan ke database');
//         // }
//         // dd(PengumpulanBerkas::latest()->first());

        
//         return redirect()->route('daftar-lomba/DaftarLomba', [
//             'id' => $validatedData['id_event']
//         ])->with('success', 'Data berhasil disimpan!');
//     }





// public function CreatePengumpulan($id_event, $id_lomba)
// {
//     $event = Event::findOrFail($id_event);
//     $lomba = Lomba::findOrFail($id_lomba);

//     $user = Auth::user();
//     // Ambil semua lomba yang terkait dengan event yang dipilih
//     $lombas = Lomba::where('id_event', $id_event)->get();

//     $pendaftaranPeserta = PendaftaranPeserta::where('id_event', $id_event)
//     ->where('id_lomba', $id_lomba)
//     ->where('id_user', Auth::id()) // Ambil hanya data pendaftaran user yang sedang login
//     ->get();


//     return view('peserta.upload-berkas', compact('event', 'lombas', 'lomba', 'pendaftaranPeserta', 'user'));
// }

public function CreatePengumpulan($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    $user = Auth::user();

    // Cek apakah user sudah mengumpulkan berkas
    $pengumpulan = PengumpulanBerkas::where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->where('id_user', $user->id)
        ->first();

    // Ambil daftar semua lomba yang tersedia (Tambahkan query ini)
    $lombas = Lomba::where('id_event', $id_event)->get();

    // Ambil data pendaftaran peserta
    $pendaftaranPeserta = PendaftaranPeserta::where('id_user', $user->id)
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->first();

    return view('peserta.upload-berkas', compact('event', 'lomba', 'pengumpulan', 'user', 'pendaftaranPeserta', 'lombas'));
}






    public function StorePengumpulan(Request $request)
    {
        $validatedData = $request->validate([
            'id_event' => 'required|exists:events,id',
            'id_lomba' => 'required|exists:lombas,id_lomba',
            'nama_tim' => 'required|string|max:255',
            'email_ketua' => 'required|email',
            'no_telp_ketua' => 'required|string|max:20',
            'institusi' => 'nullable|string|max:255',
            'lomba_diikuti' => 'required|string|max:255',
            'file_berkas_lomba' => 'nullable|array',
            'file_berkas_lomba.*' => 'file|max:20480', // Tanpa mimes
            'status' => 'nullable|string|max:50',
            'status_penilaian' => 'nullable|in: Belum Dinilai,Sudah Dinilai',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->back()->with('error', 'Anda harus login terlebih dahulu.');
        }

        $filePaths = [];

        if ($request->hasFile('file_berkas_lomba')) {
            foreach ($request->file('file_berkas_lomba') as $key => $file) {
                $filePaths[$key] = $file->store('file_berkas_lomba', 'public');
            }
        }

        // Cek apakah user sudah mengumpulkan berkas sebelumnya
        $pengumpulan = PengumpulanBerkas::where('id_user', $user->id)
            ->where('id_event', $validatedData['id_event'])
            ->where('id_lomba', $validatedData['id_lomba'])
            ->first();

        if ($pengumpulan) {
            // **Update Data Lama**
            $pengumpulan->update([
                'nama_tim' => $validatedData['nama_tim'],
                'email_ketua' => $validatedData['email_ketua'],
                'no_telp_ketua' => $validatedData['no_telp_ketua'],
                'institusi' => $validatedData['institusi'],
                'lomba_diikuti' => $validatedData['lomba_diikuti'],
                'file_berkas_lomba' => json_encode($filePaths), // Update file berkas
                'status' => $validatedData['status'],
                'status_penilaian' => $validatedData['status_penilaian'] ?? 'Belum Dinilai',
            ]);

            return redirect()->route('daftar-lomba/DaftarLomba', ['id' => $validatedData['id_event']])
                ->with('success', 'Data berhasil diperbarui!');
        } else {
            // **Buat Data Baru**
            PengumpulanBerkas::create([
                'id_user' => $user->id,
                'id_event' => $validatedData['id_event'],
                'id_lomba' => $validatedData['id_lomba'],
                'nama_tim' => $validatedData['nama_tim'],
                'email_ketua' => $validatedData['email_ketua'],
                'no_telp_ketua' => $validatedData['no_telp_ketua'],
                'institusi' => $validatedData['institusi'],
                'lomba_diikuti' => $validatedData['lomba_diikuti'],
                'file_berkas_lomba' => json_encode($filePaths),
                'status' => $validatedData['status'],
                'status_penilaian' => $validatedData['status_penilaian'] ?? 'Belum Dinilai',
            ]);

            return redirect()->route('daftar-lomba/DaftarLomba', ['id' => $validatedData['id_event']])
                ->with('success', 'Data berhasil disimpan!');
        }
    }

    public function generatePengumpulanBerkas($id_event, $id_lomba)
{
    // Ambil semua pendaftaran peserta untuk lomba dan event tertentu
    $pesertas = PendaftaranPeserta::where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->get();

    foreach ($pesertas as $peserta) {
        // Cek apakah data pengumpulan sudah ada, supaya tidak dobel
        $existing = PengumpulanBerkas::where('id_user', $peserta->id_user)
            ->where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->first();

        if (!$existing) {
            PengumpulanBerkas::create([
                'id_user' => $peserta->id_user,
                'id_event' => $peserta->id_event,
                'id_lomba' => $peserta->id_lomba,
                'nama_tim' => $peserta->nama_tim,
                'email_ketua' => $peserta->email_ketua,
                'no_telp_ketua' => $peserta->no_telp_ketua,
                'institusi' => $peserta->institusi,
                'lomba_diikuti' => $peserta->lomba_diikuti,
                'file_berkas_lomba' => null, // karena belum upload
                'status' => 'Menunggu Upload',
                'status_penilaian' => 'Belum Dinilai',
            ]);
        }
    }

    return back()->with('success', 'Data pengumpulan berkas berhasil dibuat dari pendaftaran peserta.');
}

    


    // public function UploadBerkas()
    // {
    //     return view('peserta.upload-berkas'); 
    // }


    public function IndexHasil($id)
    {
        $event = Event::findOrFail($id);
        $lombas = Lomba::where('id_event', $id)->get();
        return view('peserta.hasil-index', compact('event', 'lombas'));
    }

    public function HasilLomba($id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
    
        // Ambil daftar kriteria yang digunakan di lomba ini
        $kriteria = DB::table('kriteria')
            ->where('id_lomba', $id_lomba)
            ->pluck('nama_kriteria', 'id_kriteria'); // Ambil nama_kriteria dengan id_kriteria sebagai key
    
        // Ambil hasil total nilai dari tabel hasil_lomba dan urutkan dari tertinggi ke terendah
        $hasil_lomba = DB::table('hasil_lomba')
            ->where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->orderByDesc('total_nilai') // Urutkan dari nilai tertinggi
            ->get()
            ->keyBy('id_pengumpulan'); // Supaya bisa dicocokkan dengan id_pengumpulan
    
        // Ambil nilai dari penilaian_juri sesuai kriteria yang ada
        $penilaian = DB::table('penilaian_juri')
            ->where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->get()
            ->groupBy('id_pengumpulan'); // Kelompokkan berdasarkan id_pengumpulan
    
        // Ambil daftar tim dari pengumpulan_berkas berdasarkan id_pengumpulan
        $tim = DB::table('pengumpulan_berkas')
            ->whereIn('id_pengumpulan', $hasil_lomba->keys()) // Ambil hanya tim yang ada di hasil lomba
            ->pluck('nama_tim', 'id_pengumpulan'); // Ambil nama tim dengan id_pengumpulan sebagai key
    
        return view('peserta.hasil-lomba', compact('event', 'lomba', 'kriteria', 'hasil_lomba', 'penilaian', 'tim'));
    }



    public function DashboardPeserta($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);        
    $user = Auth::user();

    // Ambil data pendaftaran HANYA milik user yang sedang login
    $pendaftaranUserSingle = PendaftaranPeserta::where('id_user', $user->id)
    ->where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->first(); // Ambil satu data untuk kebutuhan lain

    if ($pendaftaranUserSingle) {
        $pengumpulanSingle = PengumpulanBerkas::where('id_user', $pendaftaranUserSingle->id_user)
            ->where('id_lomba', $pendaftaranUserSingle->id_lomba)
            ->first();
    
        $pendaftaranUserSingle->status_pengumpulan = $pengumpulanSingle ? 'Sudah Mengumpulkan' : 'Belum Mengumpulkan';
    }
    
    
    $pendaftaranUserList = PendaftaranPeserta::where('id_user', $user->id)
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->get() // Ambil banyak data untuk kebutuhan looping
        ->map(function ($data) {
            $data->anggota_tim = json_decode($data->anggota_tim, true) ?? [];
            $data->email_anggota = json_decode($data->email_anggota, true) ?? [];
            $data->foto_anggota = json_decode($data->foto_anggota, true) ?? [];

            $pengumpulan = PengumpulanBerkas::where('id_user', $data->id_user)
                ->where('id_lomba', $data->id_lomba)
                ->first();

            if ($pengumpulan) {
                $data->status_pengumpulan = 'Sudah Mengumpulkan';
                $penilaian = PenilaianJuri::where('id_pengumpulan', $pengumpulan->id_pengumpulan)->first();
                $data->status_penilaian = $penilaian ? $penilaian->status_penilaian : 'Belum Dinilai';
            } else {
                $data->status_pengumpulan = 'Belum Mengumpulkan';
                $data->status_penilaian = 'Belum Dinilai';
            }

            return $data;
        });

    return view('peserta.dashboard-peserta', compact('event', 'lomba', 'pendaftaranUserSingle', 'pendaftaranUserList'));
}


public function showHasilLomba($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    $jumlahPemenang = $lomba->jumlah_pemenang;

    $tanggalSekarang = Carbon::now()->translatedFormat('l, j F Y'); // contoh: Rabu, 3 Juli 2024

    // Ambil semua nama juri dari kolom-kolom
    $juriUtama = $lomba->pilih_juri;
    $juriOpsional1 = $lomba->pilih_juri_opsional_1;
    $juriOpsional2 = $lomba->pilih_juri_opsional_2;

    // Masukkan ke array, tapi hanya kalau tidak null
    $juriList = array_filter([
        $juriUtama,
        $juriOpsional1,
        $juriOpsional2,
    ]);
    
    // Ambil kriteria lomba
    $kriteria = DB::table('kriteria')
        ->where('id_lomba', $id_lomba)
        ->pluck('nama_kriteria', 'id_kriteria');

    // Ambil hasil nilai
    // Untuk data yang hanya berisi pemenang
    $hasil_lomba = DB::table('hasil_lomba')
    ->where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->orderByDesc('total_nilai')
    ->limit($jumlahPemenang)
    ->get()
    ->keyBy('id_pengumpulan');

    // Untuk data semua peserta
    $semua_hasil = DB::table('hasil_lomba')
    ->where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->orderByDesc('total_nilai')
    ->get()
    ->keyBy('id_pengumpulan');


    // Ambil penilaian juri
    $penilaian = DB::table('penilaian_juri')
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->get()
        ->groupBy('id_pengumpulan');

    // Ambil data tim (termasuk email dan institusi)
    $tim = DB::table('pengumpulan_berkas')
        ->whereIn('id_pengumpulan', $hasil_lomba->keys())
        ->select('id_pengumpulan', 'nama_tim', 'email_ketua', 'institusi') // pastikan fieldnya sesuai
        ->get()
        ->keyBy('id_pengumpulan');

    return view('peserta.hasil-lomba-pdf', compact('event', 'lomba', 'kriteria', 'hasil_lomba', 
    'semua_hasil', 'penilaian', 'tim', 'juriList','tanggalSekarang'));
}

    
    


public function cetakPDF(Request $request)
{
    // dd($request);
    $id_event = $request->input('id_event');
    $id_lomba = $request->input('id_lomba');
    $juriList = array_filter($request->input('juriList', []));
    $tanggalSekarang = $request->input('tanggal_penilaian', now()->translatedFormat('l, j F Y'));

    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    $jumlahPemenang = $lomba->jumlah_pemenang;
    // Ambil data lomba, hasil, penilaian, tim seperti biasa...

    $kriteria = DB::table('kriteria')
        ->where('id_lomba', $id_lomba)
        ->pluck('nama_kriteria', 'id_kriteria');

    // Untuk data yang hanya berisi pemenang
    $hasil_lomba = DB::table('hasil_lomba')
    ->where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->orderByDesc('total_nilai')
    ->limit($jumlahPemenang)
    ->get()
    ->keyBy('id_pengumpulan');

    // Untuk data semua peserta
    $semua_hasil = DB::table('hasil_lomba')
    ->where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->orderByDesc('total_nilai')
    ->get()
    ->keyBy('id_pengumpulan');


    $penilaian = DB::table('penilaian_juri')
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->get()
        ->groupBy('id_pengumpulan');

    $tim = DB::table('pengumpulan_berkas')
        ->whereIn('id_pengumpulan', $semua_hasil->keys())
        ->select('id_pengumpulan', 'nama_tim', 'email_ketua', 'institusi')
        ->get()
        ->keyBy('id_pengumpulan');

    $pdf = Pdf::loadView('peserta.hasil-lomba-pdf', compact(
        'event', 'lomba', 'kriteria', 'hasil_lomba', 
        'semua_hasil', 'penilaian', 'tim', 'juriList', 'tanggalSekarang'
    ));
    // dd($request->all());

    return $pdf->stream("Hasil_Lomba_Event_{$id_event}_Lomba_{$id_lomba}.pdf");
}



    
}