<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;


use App\Models\Event;
use App\Models\Lomba;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\Criterion;
use App\Models\PairwiseComparison;
use App\Models\KriteriaJuri;
use App\Models\PengumpulanBerkas;
use App\Models\PenilaianJuri;
use App\Models\HasilLomba;

class JuriController extends Controller
{
public function IndexJuri($id)
{
    $user = Auth::user();
    $event = Event::findOrFail($id);

    // Super admin: tampilkan semua
    if ($user->role === 'Super Admin') {
        $lombas = Lomba::where('id_event', $id)->get();
    }
    // Admin: hanya jika dia adalah admin dari event tsb
    elseif ($user->role === 'Admin' && $event->nama_admin === $user->username) {
        $lombas = Lomba::where('id_event', $id)->get();
    }
    // Juri: hanya lomba yang juri-nya adalah user login
    elseif ($user->role === 'Juri') {
    // Ambil semua lomba dari event ini
    $lombaSemua = Lomba::where('id_event', $id)->get();

    // Filter lomba yang cocok dengan username juri
    $lombas = $lombaSemua->filter(function ($lomba) use ($user) {
        return trim($lomba->pilih_juri) === trim($user->username) ||
               trim($lomba->pilih_juri_opsional_1) === trim($user->username) ||
               trim($lomba->pilih_juri_opsional_2) === trim($user->username);
    });

    // Konversi ke collection biasa
    $lombas = $lombas->values(); // reset index-nya

    } else {
        // Role tidak sesuai, kosongkan
        $lombas = collect(); // return collection kosong
    }


    return view('juri.index-juri', compact('event', 'lombas'));
}




 public function IndexKriteriaJuri($id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);

        // Ambil semua kriteria yang sesuai dengan id_event dan id_lomba
        $kriteria = Kriteria::where('id_event', $id_event)
                            ->where('id_lomba', $id_lomba)
                            ->get();
    
        if ($kriteria->isEmpty()) {
            return view('admin.kriteria-crud', compact('event', 'lomba', 'kriteria'));
        }
        // Ambil semua data dari tabel 'criteria'
        $criteria = Criterion::where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->get();
        
        $kriterias = KriteriaJuri::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->get();



            $groupedKriterias = KriteriaJuri::where('id_event', $id_event)
    ->where('id_lomba', $id_lomba)
    ->get()
    ->groupBy('nama_kriteria');


        return view('juri.kriteria-juri', compact('event', 'lomba', 'kriterias', 'kriteria', 'groupedKriterias','criteria'));
    }


    

    public function CreateKriteriaJuri(Request $request, $id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);

        $validated = $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'deskripsi_kriteria' => 'nullable|string',
            'jenis_kriteria' => 'required|in:cost,benefit',
            'hasil_bobot_kriteria' => 'required|string',
            'alasan' => 'nullable|string',
        ]);

        $validated['id_event'] = $id_event;
        $validated['id_lomba'] = $id_lomba;

        KriteriaJuri::create($validated);

        return redirect()->route('juri.index', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
            ->with('success', 'Kriteria juri berhasil ditambahkan.');
    }

    public function DeleteKriteriaJuri($id)
    {
        $kriteria = KriteriaJuri::findOrFail($id);
        $id_event = $kriteria->id_event;
        $id_lomba = $kriteria->id_lomba;

        $kriteria->delete();

        return redirect()->route('juri.index', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
            ->with('success', 'Kriteria juri berhasil dihapus.');
    }


public function storeMultipleKriteriaJuri(Request $request, $id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);

    $validated = $request->validate([
        'nama_kriteria' => 'required|string|max:255',
        'deskripsi_kriteria' => 'nullable|string',
        'jenis_kriteria' => 'required|in:cost,benefit',
        'alasan' => 'nullable|string',
        'hasil_bobot_kriteria' => 'required|array',
    ]);

    // Cari id_kriteria baru yang akan dipakai sama untuk semua
    $lastId = KriteriaJuri::max('id_kriteria');
    $newIdKriteria = $lastId ? $lastId + 1 : 1;

    foreach ($validated['hasil_bobot_kriteria'] as $idKriteriaAsal => $bobot) {
        KriteriaJuri::create([
            'id_kriteria' => $newIdKriteria,
            'id_event' => $id_event,
            'id_lomba' => $id_lomba,
            'nama_kriteria' => $validated['nama_kriteria'],
            'deskripsi_kriteria' => $validated['deskripsi_kriteria'],
            'jenis_kriteria' => $validated['jenis_kriteria'],
            'hasil_bobot_kriteria' => $bobot,
            'alasan' => $validated['alasan'],
        ]);
    }

    return redirect()->route('juri.index', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
        ->with('success', 'Semua kriteria juri berhasil ditambahkan.');
}



    


    // public function ListPeserta(Request $request, $id_event, $id_lomba)
    // {
    //     $event = Event::findOrFail($id_event);
    //     $lomba = Lomba::findOrFail($id_lomba);

    //     $juriList = array_filter([
    //         $lomba->pilih_juri,
    //         $lomba->pilih_juri_opsional_1,
    //         $lomba->pilih_juri_opsional_2,
    //     ]);
    //     // dd($juriList);
        
    //     $tanggalSekarang = $request->input('tanggal_penilaian', now()->translatedFormat('l, j F Y'));

    //     // Ambil username juri dari field lomba
    //     $usernameJuriList = array_filter([
    //         $lomba->pilih_juri,
    //         $lomba->pilih_juri_opsional_1,
    //         $lomba->pilih_juri_opsional_2,
    //     ]);

    //     // Ambil user yang login
    //     $loggedInUser = Auth::user();

    //     // Cek apakah user yang login termasuk juri yang sah (berdasarkan username)
    //     if (!in_array($loggedInUser->username, $usernameJuriList) && 
    //         $loggedInUser->role != 'Super Admin' && 
    //         $loggedInUser->username != $event->nama_admin) {
    //         abort(403, 'Kamu bukan juri yang ditugaskan untuk lomba ini.');
    //     }

    //     // Ambil ID juri dari database berdasarkan username juri
    //     $idJuriList = DB::table('users')
    //         ->whereIn('username', $usernameJuriList)
    //         ->pluck('id')
    //         ->toArray();

    //     // Ambil semua pengumpulan berkas untuk event dan lomba ini
    //     $pengumpulan = PengumpulanBerkas::where('id_event', $id_event)
    //         ->where('id_lomba', $id_lomba)
    //         ->get()
    //         ->map(function ($upload) use ($id_event, $id_lomba, $idJuriList, $loggedInUser) {
    //             // Decode berkas lomba
    //             $upload->file_berkas_lomba = json_decode($upload->file_berkas_lomba, true) ?? [];

    //             // Hitung jumlah juri yang sudah menilai pengumpulan ini
    //             $jumlahJuriSudahNilai = DB::table('penilaian_juri')
    //                 ->where('id_event', $id_event)
    //                 ->where('id_lomba', $id_lomba)
    //                 ->where('id_pengumpulan', $upload->id_pengumpulan)
    //                 ->whereIn('id_juri', $idJuriList)
    //                 ->distinct('id_juri')
    //                 ->count('id_juri');

    //             // Hitung total juri yang ditugaskan
    //             $jumlahJuri = count($idJuriList);

    //             // Tentukan status penilaian
    //             if ($jumlahJuriSudahNilai === 0) {
    //                 $upload->status_penilaian = 'Belum Dinilai';
    //             } elseif ($jumlahJuriSudahNilai < $jumlahJuri) {
    //                 $upload->status_penilaian = $jumlahJuri > 1 ? 'On Progress' : 'Sudah Dinilai';
    //             } else {
    //                 $upload->status_penilaian = 'Sudah Dinilai';
    //             }

    //             // Cek apakah juri ini sudah menilai
    //             $sudahDinilaiOlehUserIni = DB::table('penilaian_juri')
    //                 ->where('id_event', $id_event)
    //                 ->where('id_lomba', $id_lomba)
    //                 ->where('id_pengumpulan', $upload->id_pengumpulan)
    //                 ->where('id_juri', $loggedInUser->id)
    //                 ->exists();

    //             // Tampilkan tombol nilai hanya jika belum dinilai oleh user ini
    //             $upload->show_nilai_button = !$sudahDinilaiOlehUserIni;

    //             return $upload;
    //         });

    //     return view('juri.list-peserta', compact('event', 'lomba', 'pengumpulan', 'tanggalSekarang', 'usernameJuriList', 'juriList'));
    // }




    public function ListPeserta(Request $request, $id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);

        $juriList = array_filter([
            $lomba->pilih_juri,
            $lomba->pilih_juri_opsional_1,
            $lomba->pilih_juri_opsional_2,
        ]);

        $tanggalSekarang = $request->input('tanggal_penilaian', now()->translatedFormat('l, j F Y'));

        // $usernameJuriList = array_filter([
        //     $lomba->pilih_juri,
        //     $lomba->pilih_juri_opsional_1,
        //     $lomba->pilih_juri_opsional_2,
        // ]);

      $usernameJuriList = array_filter([
            $lomba->pilih_juri,
            $lomba->pilih_juri_opsional_1,
            $lomba->pilih_juri_opsional_2,
        ]);

        // Ambil detail user juri (nama lengkap + username)
        $juriUsers = DB::table('users')
            ->whereIn('username', $usernameJuriList)
            ->get(); // jangan pakai pluck agar bisa ambil lebih dari satu kolom


        $loggedInUser = Auth::user();

        if (!in_array($loggedInUser->username, $usernameJuriList) && 
            $loggedInUser->role != 'Super Admin' && 
            $loggedInUser->username != $event->nama_admin) {
            abort(403, 'Kamu bukan juri yang ditugaskan untuk lomba ini.');
        }

        $idJuriList = DB::table('users')
            ->whereIn('username', $usernameJuriList)
            ->pluck('id')
            ->toArray();

        $pengumpulan = PengumpulanBerkas::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->get()
            ->map(function ($upload) use ($id_event, $id_lomba, $idJuriList, $loggedInUser) {
                $upload->file_berkas_lomba = json_decode($upload->file_berkas_lomba, true) ?? [];

                $jumlahJuriSudahNilai = DB::table('penilaian_juri')
                    ->where('id_event', $id_event)
                    ->where('id_lomba', $id_lomba)
                    ->where('id_pengumpulan', $upload->id_pengumpulan)
                    ->whereIn('id_juri', $idJuriList)
                    ->distinct('id_juri')
                    ->count('id_juri');

                $jumlahJuri = count($idJuriList);

                if ($loggedInUser->role === 'Juri') {
                    // Cek status hanya untuk juri ini sendiri
                    $sudahDinilaiOlehUserIni = DB::table('penilaian_juri')
                        ->where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->where('id_pengumpulan', $upload->id_pengumpulan)
                        ->where('id_juri', $loggedInUser->id)
                        ->exists();

                    $upload->status_penilaian = $sudahDinilaiOlehUserIni ? 'Sudah Dinilai' : 'Belum Dinilai';
                } else {
                    // Admin dan Super Admin → gabungan semua juri
                    if ($jumlahJuriSudahNilai === 0) {
                        $upload->status_penilaian = 'Belum Dinilai';
                    } elseif ($jumlahJuriSudahNilai < $jumlahJuri) {
                        $upload->status_penilaian = $jumlahJuri > 1 ? 'On Progress' : 'Sudah Dinilai';
                    } else {
                        $upload->status_penilaian = 'Sudah Dinilai';
                    }
                }

                $upload->show_nilai_button = DB::table('penilaian_juri')
                    ->where('id_event', $id_event)
                    ->where('id_lomba', $id_lomba)
                    ->where('id_pengumpulan', $upload->id_pengumpulan)
                    ->where('id_juri', $loggedInUser->id)
                    ->doesntExist();

                return $upload;
            });

        return view('juri.list-peserta', compact('event', 'lomba', 'pengumpulan', 'tanggalSekarang', 'usernameJuriList', 'juriList','juriUsers'));
    }




public function CreateNilai($id_event, $id_lomba, $id_pengumpulan)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    $juri = Auth::user();
    
    $pengumpulan = PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)->firstOrFail();
    // $kriteria = Kriteria::where('id_lomba', $id_lomba)->get();
    $criteria = Criterion::where('id_lomba', $id_lomba)->get();
    $upload = PengumpulanBerkas::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->first(); // Ambil satu

    $upload->file_berkas_lomba = json_decode($upload->file_berkas_lomba, true) ?? [];


    return view('juri.nilai-create', compact('event','lomba', 'pengumpulan', 'juri', 'criteria', 'upload'));
}



    // public function StoreNilai(Request $request, $id_event, $id_lomba, $id_pengumpulan)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'id_juri' => 'required',
    //         'id_event' => 'required',
    //         'id_lomba' => 'required',
    //         'id_pengumpulan' => 'required',
    //         'status_penilaian' => 'nullable|in: Belum Dinilai,Sudah Dinilai',
    //         'nama_juri' => 'required|string',
    //         'nilai.*' => 'required|integer|min:0|max:100', // Validasi nilai harus angka 0-100
    //     ]);

    //     foreach ($request->kriteria_id as $index => $id_kriteria) {
    //         PenilaianJuri::create([
    //             'id_juri' => $request->id_juri,
    //             'id_event' => $request->id_event,
    //             'id_lomba' => $request->id_lomba,
    //             'id_kriteria' => $id_kriteria,
    //             'id_pengumpulan' => $request->id_pengumpulan,
    //             'status_penilaian' => $request->status_penilaian,
    //             'nama_juri' => $request->nama_juri,
    //             'nilai_kriteria' => $request->nilai[$index],
    //         ]);
    //     }

    //     // Update status_penilaian di tabel pengumpulan_berkas
    //     PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)
    //     ->update(['status_penilaian' => 'Sudah Dinilai']); // Update ke "Sudah Dinilai"


    //     return redirect()->route('lomba.kriteria', ['id_event' => $id_event, 'id_lomba' => $id_lomba])->with('success', 'Penilaian berhasil disimpan!');
    // }





    // public function StoreNilai(Request $request, $id_event, $id_lomba, $id_pengumpulan)
    // {
    //     $request->validate([
    //         'id_juri' => 'required',
    //         'id_event' => 'required',
    //         'id_lomba' => 'required',
    //         'id_pengumpulan' => 'required',
    //         'status_penilaian' => 'nullable|in: Belum Dinilai,Sudah Dinilai',
    //         'nama_juri' => 'required|string',
    //         'nilai.*' => 'required|integer|min:0|max:100', 
    //     ]);

    //     foreach ($request->kriteria_id as $index => $id_kriteria) {
    //         PenilaianJuri::create([
    //             'id_juri' => $request->id_juri,
    //             'id_event' => $request->id_event,
    //             'id_lomba' => $request->id_lomba,
    //             'id_kriteria' => $id_kriteria,
    //             'id_pengumpulan' => $request->id_pengumpulan,
    //             'status_penilaian' => $request->status_penilaian,
    //             'nama_juri' => $request->nama_juri,
    //             'nilai_kriteria' => $request->nilai[$index],
    //         ]);
    //     }

    //     // Update status_penilaian di tabel pengumpulan_berkas
    //     PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)
    //         ->update(['status_penilaian' => 'Sudah Dinilai']);

    //     // **Panggil fungsi hitung total nilai MAUT**
    //     $this->hitungTotalNilaiMaut($request->id_juri, $id_event, $id_lomba, $id_pengumpulan);

    //     return redirect()->route('lomba.kriteria', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
    //         ->with('success', 'Penilaian berhasil disimpan dan total nilai telah dihitung!');
    // }


    public function StoreNilai(Request $request, $id_event, $id_lomba, $id_pengumpulan)
    {
        $request->validate([
            'id_event' => 'required',
            'id_lomba' => 'required',
            'id_pengumpulan' => 'required',
            'status_penilaian' => 'nullable|in: Belum Dinilai,Sudah Dinilai',
            'nilai.*' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable|string',
        ]);
            
        $user = Auth::user();

        foreach ($request->criteria_id as $index => $id_criteria) {  // sekarang pake $id_criteria dan bukan $id_kriteria
$criteria = DB::table('criteria')
    ->where('id_lomba', $id_lomba)
    ->where('id_event', $id_event)
    ->where('id', $id_criteria)
    ->first();


    if ($criteria) {
        PenilaianJuri::create([
            'id_juri' => $user->id,
            'id_event' => $request->id_event,
            'id_lomba' => $request->id_lomba,
            'id_kriteria' => $id_criteria,   // meskipun namanya id_kriteria di tabel PenilaianJuri, isi dari criteria id
            'id_pengumpulan' => $request->id_pengumpulan,
            'status_penilaian' => $request->status_penilaian,
            'deskripsi' => $request->deskripsi,
            'nama_juri' => $user->nama,
            'nilai_kriteria' => $request->nilai[$index],
            'jenis_kriteria' => $criteria->attribute,          // ganti dari jenis_kriteria ke atribute
            'hasil_bobot_kriteria' => $criteria->weight,      // ganti dari hasil_bobot_kriteria ke weight
        ]);
    }
}


        PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)
            ->update(['status_penilaian' => 'Sudah Dinilai']);
    
        // 🔥 **Hitung ulang semua peserta dalam event & lomba ini**
        $this->hitungTotalNilaiMautSemuaPeserta($request->id_juri, $id_event, $id_lomba);
    
        return redirect()->route('peserta.list', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
            ->with('success', 'Penilaian berhasil disimpan dan semua total nilai telah diperbarui!');
    }
    

    public function EditNilai($id_event, $id_lomba, $id_pengumpulan)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
        $juri = Auth::user(); // Juri login saat ini
    
        $pengumpulan = PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)->firstOrFail();
        // $kriteria = Kriteria::where('id_lomba', $id_lomba)->get();
        $criteria = Criterion::where('id_lomba', $id_lomba)->get();
    
        // Ambil penilaian yang sudah ada oleh juri ini untuk pengumpulan ini
        $nilai = PenilaianJuri::where([
            'id_juri' => $juri->id,
            'id_event' => $id_event,
            'id_lomba' => $id_lomba,
            'id_pengumpulan' => $id_pengumpulan,
        ])->orderBy('id_kriteria')->get()->keyBy('id_kriteria');

        $upload = PengumpulanBerkas::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->first(); // Ambil satu

        $upload->file_berkas_lomba = json_decode($upload->file_berkas_lomba, true) ?? [];

        return view('juri.nilai-edit', compact('event', 'lomba', 'pengumpulan', 'juri', 'criteria', 'nilai', 'upload'));
    }
    




public function UpdateNilai(Request $request, $id_event, $id_lomba, $id_pengumpulan)
{
    $request->validate([
        'id_juri' => 'required',
        'id_event' => 'required',
        'id_lomba' => 'required',
        'id_pengumpulan' => 'required',
        'status_penilaian' => 'nullable|in:Belum Dinilai,Sudah Dinilai',
        'nama_juri' => 'required|string',
        'nilai.*' => 'required|integer|min:0|max:100', // Validasi nilai harus angka 0-100
    ]);

    foreach ($request->criteria_id as $index => $id_criteria) {
$criteria = DB::table('criteria')
    ->where('id_lomba', $id_lomba)
    ->where('id_event', $id_event)
    ->where('id', $id_criteria)
    ->first();

    if ($criteria) {
        PenilaianJuri::where([
            'id_juri' => $request->id_juri,
            'id_event' => $request->id_event,
            'id_lomba' => $request->id_lomba,
            'id_kriteria' => $id_criteria,
            'id_pengumpulan' => $request->id_pengumpulan,
        ])->update([
            'nilai_kriteria' => $request->nilai[$index],
            'jenis_kriteria' => $criteria->attribute,
            'hasil_bobot_kriteria' => $criteria->weight,
        ]);
    }
}


    // Update status_penilaian di tabel pengumpulan_berkas
PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)
    ->update(['status_penilaian' => 'Sudah Dinilai']);


    // Perbarui total nilai di tabel HasilLomba
    $this->UpdateTotalNilai($id_event, $id_lomba, $id_pengumpulan, $request->id_juri);

    return redirect()->route('peserta.list', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
        ->with('success', 'Penilaian berhasil diperbarui!');
}




// public function UpdateNilai(Request $request, $id_event, $id_lomba, $id_pengumpulan)
// {
//     $request->validate([
//         'kriteria_id' => 'required|array',
//         'nilai.*' => 'required|integer|min:0|max:100',
//         'deskripsi' => 'nullable|string',
//     ]);

//     $juri = Auth::user();

//     foreach ($request->kriteria_id as $index => $id_kriteria) {
//         $kriteria = DB::table('kriteria')->where('id_kriteria', $id_kriteria)->first();

//         if ($kriteria) {
//             $penilaian = PenilaianJuri::where([
//                 'id_juri' => $juri->id,
//                 'id_event' => $id_event,
//                 'id_lomba' => $id_lomba,
//                 'id_pengumpulan' => $id_pengumpulan,
//                 'id_kriteria' => $id_kriteria,
//             ])->first();

//             if ($penilaian) {
//                 // Update existing record
//                 $penilaian->update([
//                     'nilai_kriteria' => $request->nilai[$index],
//                     'jenis_kriteria' => $kriteria->jenis_kriteria,
//                     'hasil_bobot_kriteria' => $kriteria->hasil_bobot_kriteria,
//                     'deskripsi' => $request->deskripsi,
//                 ]);
//             } else {
//                 // Create new record if not exist
//                 PenilaianJuri::create([
//                     'id_juri' => $juri->id,
//                     'id_event' => $id_event,
//                     'id_lomba' => $id_lomba,
//                     'id_kriteria' => $id_kriteria,
//                     'id_pengumpulan' => $id_pengumpulan,
//                     'nilai_kriteria' => $request->nilai[$index],
//                     'jenis_kriteria' => $kriteria->jenis_kriteria,
//                     'hasil_bobot_kriteria' => $kriteria->hasil_bobot_kriteria,
//                     'nama_juri' => $juri->username,
//                     'deskripsi' => $request->deskripsi,
//                     'status_penilaian' => 'Sudah Dinilai',
//                 ]);
//             }
//         }
//     }

//     // Tandai pengumpulan sudah dinilai
//     PengumpulanBerkas::where('id_pengumpulan', $id_pengumpulan)
//         ->update(['status_penilaian' => 'Sudah Dinilai']);

//     // Hitung ulang nilai total semua peserta
//     $this->hitungTotalNilaiMautSemuaPeserta($juri->id, $id_event, $id_lomba);

//     return redirect()->route('peserta.list', [
//         'id_event' => $id_event,
//         'id_lomba' => $id_lomba
//     ])->with('success', 'Penilaian berhasil diperbarui!');
// }


public function hitungTotalNilaiMautSemuaPeserta($id_juri, $id_event, $id_lomba)
{
    // 1️⃣ Ambil semua peserta dalam event & lomba ini
    $semua_peserta = PenilaianJuri::where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->select('id_pengumpulan')
        ->distinct()
        ->get();

    // 2️⃣ Hitung ulang untuk setiap peserta
    foreach ($semua_peserta as $peserta) {
        $this->hitungTotalNilaiMaut($id_juri, $id_event, $id_lomba, $peserta->id_pengumpulan);
    }
}



// public function hitungTotalNilaiMaut($id_juri, $id_event, $id_lomba, $id_pengumpulan)
// {
//     // Ambil data penilaian
//     $penilaian = PenilaianJuri::where('id_juri', $id_juri)
//         ->where('id_event', $id_event)
//         ->where('id_lomba', $id_lomba)
//         ->where('id_pengumpulan', $id_pengumpulan)
//         ->get();

//     if ($penilaian->isEmpty()) {
//         return;
//     }

//     // Ambil semua kriteria unik dari penilaian
//     $kriteria_ids = $penilaian->pluck('id_kriteria')->unique();

//     // Hitung nilai terbesar dan terkecil di semua peserta untuk setiap kriteria
//     $nilai_terbesar = [];
//     $nilai_terkecil = [];

//     foreach ($kriteria_ids as $id_kriteria) {
//         $nilai_kriteria_all = PenilaianJuri::where('id_event', $id_event)
//             ->where('id_lomba', $id_lomba)
//             ->where('id_kriteria', $id_kriteria)
//             ->pluck('nilai_kriteria')
//             ->toArray();

//         $nilai_terbesar[$id_kriteria] = max($nilai_kriteria_all);
//         $nilai_terkecil[$id_kriteria] = min($nilai_kriteria_all);
//     }

//     // Gabungkan dan rata-ratakan nilai duplikat
//     $rata_nilai_per_kriteria = [];
//     foreach ($kriteria_ids as $id_kriteria) {
//         $nilai_kriteria = $penilaian->where('id_kriteria', $id_kriteria)->pluck('nilai_kriteria')->toArray();
//         $rata_nilai_per_kriteria[$id_kriteria] = count($nilai_kriteria) > 0 ? array_sum($nilai_kriteria) / count($nilai_kriteria) : 0;
//     }

//     // Ambil data kriteria (jenis dan bobot dari satu perwakilan penilaian)
// $data_kriteria = Criterion::whereIn('id', $kriteria_ids)->get()->keyBy('id');

//     // Hitung total MAUT
//     $total_nilai = 0;
//     foreach ($rata_nilai_per_kriteria as $id_kriteria => $rata_nilai) {
// $kriteria = $data_kriteria[$id_kriteria] ?? null;

// if (!$kriteria) continue; // Skip kalau data gak ketemu
//         $bobot = $kriteria->weight;
//         $jenis = $kriteria->attribute;

//         if ($jenis === 'benefit') {
//             $normalisasi = ($nilai_terbesar[$id_kriteria] > 0) ? $rata_nilai / $nilai_terbesar[$id_kriteria] : 0;
//         } elseif ($jenis === 'cost') {
//             $normalisasi = ($rata_nilai > 0) ? $nilai_terkecil[$id_kriteria] / $rata_nilai : 0;
//         } else {
//             $normalisasi = 0;
//         }

//         $total_nilai += $normalisasi * ($bobot);
//     }

//     // Ubah ke skala 100
//     $total_nilai = round($total_nilai * 100, 2);
// dd($total_nilai);

//     // Simpan
//     HasilLomba::updateOrCreate(
//         [
//             'id_event' => $id_event,
//             'id_lomba' => $id_lomba,
//             'id_pengumpulan' => $id_pengumpulan,
//             'id_juri' => $id_juri,
//         ],
//         ['total_nilai' => $total_nilai]
//     );
// }



public function hitungTotalNilaiMaut($id_juri, $id_event, $id_lomba, $id_pengumpulan)
{
    $penilaian = PenilaianJuri::where('id_juri', $id_juri)
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->where('id_pengumpulan', $id_pengumpulan)
        ->get();

    if ($penilaian->isEmpty()) return;

    $kriteria_ids = $penilaian->pluck('id_kriteria')->unique();

    $nilai_terbesar = [];
    $nilai_terkecil = [];

    foreach ($kriteria_ids as $id_kriteria) {
        $nilai_kriteria_all = PenilaianJuri::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->where('id_kriteria', $id_kriteria)
            ->pluck('nilai_kriteria')
            ->toArray();

        $nilai_terbesar[$id_kriteria] = max($nilai_kriteria_all);
        $nilai_terkecil[$id_kriteria] = min($nilai_kriteria_all);
    }

    $rata_nilai_per_kriteria = [];
    foreach ($kriteria_ids as $id_kriteria) {
        $nilai_kriteria = $penilaian->where('id_kriteria', $id_kriteria)->pluck('nilai_kriteria')->toArray();
        $rata_nilai_per_kriteria[$id_kriteria] = count($nilai_kriteria) > 0 ? array_sum($nilai_kriteria) / count($nilai_kriteria) : 0;
    }

    // Hitung total MAUT
    $total_nilai = 0;
    foreach ($rata_nilai_per_kriteria as $id_kriteria => $rata_nilai) {
        $penilaian_kriteria = $penilaian->where('id_kriteria', $id_kriteria)->first();

        if (!$penilaian_kriteria) continue;

        $bobot = $penilaian_kriteria->hasil_bobot_kriteria;
        $jenis = $penilaian_kriteria->jenis_kriteria;

        if ($jenis === 'benefit') {
            $normalisasi = ($nilai_terbesar[$id_kriteria] > 0) ? $rata_nilai / $nilai_terbesar[$id_kriteria] : 0;
        } elseif ($jenis === 'cost') {
            $normalisasi = ($rata_nilai > 0) ? $nilai_terkecil[$id_kriteria] / $rata_nilai : 0;
        } else {
            $normalisasi = 0;
        }

        $total_nilai += $normalisasi * $bobot;
    }

    $total_nilai = round($total_nilai * 100, 2);
// dd($total_nilai);
    HasilLomba::updateOrCreate(
        [
            'id_event' => $id_event,
            'id_lomba' => $id_lomba,
            'id_pengumpulan' => $id_pengumpulan,
            'id_juri' => $id_juri,
        ],
        ['total_nilai' => $total_nilai]
    );
}



public function UpdateTotalNilai($id_event, $id_lomba, $id_pengumpulan, $id_juri)
{
    // 1️⃣ Ambil data penilaian juri yang terkait
    $penilaian = PenilaianJuri::where('id_juri', $id_juri)
        ->where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->where('id_pengumpulan', $id_pengumpulan)
        ->get();

    if ($penilaian->isEmpty()) {
        return;
    }

    // 2️⃣ Ambil id_kriteria unik
    $id_kriteria = $penilaian->pluck('id_kriteria')->unique();

    // 3️⃣ Hitung nilai max & min untuk setiap kriteria
    $nilai_terbesar = [];
    $nilai_terkecil = [];

    foreach ($id_kriteria as $idk) {
        $nilai_kriteria = PenilaianJuri::where('id_event', $id_event)
            ->where('id_lomba', $id_lomba)
            ->where('id_kriteria', $idk)
            ->pluck('nilai_kriteria')
            ->toArray();

        if (!empty($nilai_kriteria)) {
            $nilai_terbesar[$idk] = max($nilai_kriteria);
            $nilai_terkecil[$idk] = min($nilai_kriteria);
        }
    }

    // 4️⃣ Hitung total nilai (MAUT)
    $total_nilai = 0;
    foreach ($penilaian as $p) {
        $jenis_kriteria = $p->jenis_kriteria; // Dari PenilaianJuri
        $bobot = $p->hasil_bobot_kriteria;    // Dari PenilaianJuri

        if ($jenis_kriteria === 'benefit') {
            $normalisasi = ($nilai_terbesar[$p->id_kriteria] > 0)
                ? $p->nilai_kriteria / $nilai_terbesar[$p->id_kriteria]
                : 0;
        } elseif ($jenis_kriteria === 'cost') {
            $normalisasi = ($p->nilai_kriteria > 0)
                ? $nilai_terkecil[$p->id_kriteria] / $p->nilai_kriteria
                : 0;
        } else {
            $normalisasi = 0;
        }

        $total_nilai += $normalisasi * ($bobot);
    }

    // 5️⃣ Skala 100 dan simpan
    $total_nilai = round($total_nilai * 100, 2);

    HasilLomba::updateOrCreate(
        [
            'id_event' => $id_event,
            'id_lomba' => $id_lomba,
            'id_pengumpulan' => $id_pengumpulan,
            'id_juri' => $id_juri,
        ],
        ['total_nilai' => $total_nilai]
    );
}



    // public function UpdateTotalNilai($id_event, $id_lomba, $id_pengumpulan, $id_juri)
    // {
    //     // 1️⃣ Ambil data penilaian juri yang terkait
    //     $penilaian = PenilaianJuri::where('id_juri', $id_juri)
    //         ->where('id_event', $id_event)
    //         ->where('id_lomba', $id_lomba)
    //         ->where('id_pengumpulan', $id_pengumpulan)
    //         ->get();

    //     // Jika tidak ada penilaian, keluar
    //     if ($penilaian->isEmpty()) {
    //         return;
    //     }

    //     // 2️⃣ Ambil data kriteria (bobot & jenis kriteria)
    //     $kriteria = Kriteria::whereIn('id_kriteria', $penilaian->pluck('id_kriteria'))->get();

    //     // 3️⃣ Cari nilai terbesar & terkecil per kriteria
    //     $nilai_terbesar = [];
    //     $nilai_terkecil = [];

    //     foreach ($kriteria as $k) {
    //         $nilai_kriteria = PenilaianJuri::where('id_event', $id_event)
    //             ->where('id_lomba', $id_lomba)
    //             ->where('id_kriteria', $k->id_kriteria)
    //             ->pluck('nilai_kriteria')
    //             ->toArray();

    //         if (!empty($nilai_kriteria)) {
    //             $nilai_terbesar[$k->id_kriteria] = max($nilai_kriteria);
    //             $nilai_terkecil[$k->id_kriteria] = min($nilai_kriteria);
    //         }
    //     }
    //     // dd($nilai_terbesar, $nilai_terkecil);
    //     // 4️⃣ Hitung total nilai MAUT
    //     $total_nilai = 0;
    //     foreach ($penilaian as $p) {
    //         $jenis_kriteria = $p->jenis_kriteria; // Benefit atau Cost
    //         $bobot = $p->hasil_bobot_kriteria; // Bobot langsung dari PenilaianJuri

    //         // Normalisasi berdasarkan jenis kriteria
    //         if ($jenis_kriteria === "benefit") {
    //             $normalisasi = ($nilai_terbesar[$p->id_kriteria] > 0) ? 
    //                 $p->nilai_kriteria / $nilai_terbesar[$p->id_kriteria] : 0;
    //         } elseif ($jenis_kriteria === "cost") {
    //             $normalisasi = ($p->nilai_kriteria > 0) ? 
    //                 $nilai_terkecil[$p->id_kriteria] / $p->nilai_kriteria : 0;
    //         } else {
    //             $normalisasi = 0; // Jika tidak ada jenis kriteria
    //         }

    //         // Perhitungan nilai akhir
    //         $total_nilai += $normalisasi * ($bobot / 100);
    //     }

    //     // Konversi ke skala 100%
    //     $total_nilai = round($total_nilai * 100, 2);

    //     // 5️⃣ Simpan atau update total_nilai di tabel HasilLomba
    //     HasilLomba::updateOrCreate(
    //         [
    //             'id_event' => $id_event,
    //             'id_lomba' => $id_lomba,
    //             'id_pengumpulan' => $id_pengumpulan,
    //             'id_juri' => $id_juri,
    //         ],
    //         ['total_nilai' => $total_nilai]
    //     );
    // }




    public function showBeritaAcara($id_event, $id_lomba)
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

    return view('juri.berita-acara', compact('event', 'lomba', 'kriteria', 'hasil_lomba', 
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

    $pdf = Pdf::loadView('juri.berita-acara', compact(
        'event', 'lomba', 'kriteria', 'hasil_lomba', 
        'semua_hasil', 'penilaian', 'tim', 'juriList', 'tanggalSekarang'
    ));
    // dd($request->all());

    return $pdf->stream("Berita_Acara_Event_{$id_event}_Lomba_{$id_lomba}.pdf");
}


    public function downloadPDF($id_event, $id_lomba)
    {
        $pdf = Pdf::loadView('juri.berita-acara', compact('id_event', 'id_lomba'));
        return $pdf->download("Berita_Acara_Event_{$id_event}_Lomba_{$id_lomba}.pdf");
    }



// public function showDetailMaut($id_event, $id_lomba)
// {
//     $event = Event::findOrFail($id_event);
//     $lomba = Lomba::findOrFail($id_lomba);

//     $semua_peserta = PenilaianJuri::where('id_event', $id_event)
//         ->where('id_lomba', $id_lomba)
//         ->select('id_pengumpulan')
//         ->distinct()
//         ->get()
//         ->map(function ($item) {
//             $item->nama_tim = \App\Models\PengumpulanBerkas::where('id_pengumpulan', $item->id_pengumpulan)->value('nama_tim');
//             return $item;
//     });


//     $penilaian = PenilaianJuri::where('id_event', $id_event)
//         ->where('id_lomba', $id_lomba)
//         ->get();

//     if ($penilaian->isEmpty()) {
//         return back()->with('error', 'Tidak ada data penilaian.');
//     }

//     $kriteria_ids = $penilaian->pluck('id_kriteria')->unique();
//     // $data_kriteria = Kriteria::whereIn('id_kriteria', $kriteria_ids)->get()->keyBy('id_kriteria');
// $data_kriteria = Criterion::whereIn('id', $kriteria_ids)->get()->keyBy('id');

//     $nilai_terbesar = [];
//     $nilai_terkecil = [];
//     foreach ($kriteria_ids as $id_kriteria) {
//         $nilai_all = $penilaian->where('id_kriteria', $id_kriteria)->pluck('nilai_kriteria')->toArray();
//         $nilai_terbesar[$id_kriteria] = max($nilai_all);
//         $nilai_terkecil[$id_kriteria] = min($nilai_all);
//     }

//     $data_nilai_awal = [];
//     $matrix_normalisasi = [];
//     $matrix_bobot_normalisasi = [];
//     $nilai_utilitas_01 = [];
//     $nilai_utilitas_100 = [];

//     foreach ($semua_peserta as $peserta) {
//         $id_pengumpulan = $peserta->id_pengumpulan;
//         $data_nilai_awal[$id_pengumpulan] = [];
//         $matrix_normalisasi[$id_pengumpulan] = [];
//         $matrix_bobot_normalisasi[$id_pengumpulan] = [];

//         $total_utilitas = 0;

//         foreach ($kriteria_ids as $id_kriteria) {
//             $nilai_kriteria_arr = $penilaian->where('id_pengumpulan', $id_pengumpulan)
//                 ->where('id_kriteria', $id_kriteria)
//                 ->pluck('nilai_kriteria')
//                 ->toArray();

//             $bobot_arr = $penilaian->where('id_pengumpulan', $id_pengumpulan)
//                 ->where('id_kriteria', $id_kriteria)
//                 ->pluck('hasil_bobot_kriteria')
//                 ->toArray();

//             $avg_nilai = count($nilai_kriteria_arr) > 0 ? array_sum($nilai_kriteria_arr) / count($nilai_kriteria_arr) : 0;
//             $avg_bobot = count($bobot_arr) > 0 ? array_sum($bobot_arr) / count($bobot_arr) : 0;

//             $jenis = $data_kriteria[$id_kriteria]->attribute ?? '';

//             $data_nilai_awal[$id_pengumpulan][$id_kriteria] = $avg_nilai;

//             // Normalisasi
//             if ($jenis === 'benefit') {
//                 $normalisasi = $nilai_terbesar[$id_kriteria] > 0 ? $avg_nilai / $nilai_terbesar[$id_kriteria] : 0;
//             } elseif ($jenis === 'cost') {
//                 $normalisasi = $avg_nilai > 0 ? $nilai_terkecil[$id_kriteria] / $avg_nilai : 0;
//             } else {
//                 $normalisasi = 0;
//             }

//             $matrix_normalisasi[$id_pengumpulan][$id_kriteria] = round($normalisasi, 4);

//             $bobot_dikali_normalisasi = $avg_bobot * $normalisasi;
//             $matrix_bobot_normalisasi[$id_pengumpulan][$id_kriteria] = round($bobot_dikali_normalisasi, 4);

//             $total_utilitas += $bobot_dikali_normalisasi;
//         }

//         $nilai_utilitas_01[$id_pengumpulan] = round($total_utilitas, 4);
//         $nilai_utilitas_100[$id_pengumpulan] = round($total_utilitas * 100, 2);
//     }

//     arsort($nilai_utilitas_100);

//     return view('juri.detail', compact(
//         'event', 'lomba', 'semua_peserta', 'data_kriteria',
//         'data_nilai_awal', 'nilai_terbesar', 'nilai_terkecil',
//         'matrix_normalisasi', 'matrix_bobot_normalisasi',
//         'nilai_utilitas_01', 'nilai_utilitas_100'
//     ));
// }


public function showDetailMaut($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);

    // Ambil semua peserta unik berdasarkan id_pengumpulan
    $semua_peserta = PenilaianJuri::where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->select('id_pengumpulan')
        ->distinct()
        ->get()
        ->map(function ($item) {
            $item->nama_tim = \App\Models\PengumpulanBerkas::where('id_pengumpulan', $item->id_pengumpulan)
                ->value('nama_tim');
            return $item;
        });

    // Ambil semua penilaian untuk event & lomba tsb
    $penilaian = PenilaianJuri::where('id_event', $id_event)
        ->where('id_lomba', $id_lomba)
        ->get();

    if ($penilaian->isEmpty()) {
        return back()->with('error', 'Tidak ada data penilaian.');
    }

    // Ambil id kriteria unik yang digunakan (menggunakan 'id_kriteria' dari penilaian)
    $kriteria_ids = $penilaian->pluck('id_kriteria')->unique();

    // Ambil data kriteria sesuai id yang ada
    $data_kriteria = Criterion::whereIn('id', $kriteria_ids)->get()->keyBy('id');

    // Cari nilai terbesar dan terkecil per kriteria, dari seluruh peserta
    $nilai_terbesar = [];
    $nilai_terkecil = [];
    foreach ($kriteria_ids as $id_kriteria) {
        $nilai_all = $penilaian->where('id_kriteria', $id_kriteria)->pluck('nilai_kriteria')->toArray();

        // Pastikan array tidak kosong sebelum max/min
        if (count($nilai_all) > 0) {
            $nilai_terbesar[$id_kriteria] = max($nilai_all);
            $nilai_terkecil[$id_kriteria] = min($nilai_all);
        } else {
            $nilai_terbesar[$id_kriteria] = 0;
            $nilai_terkecil[$id_kriteria] = 0;
        }
    }

    // Inisialisasi array hasil
    $data_nilai_awal = [];
    $matrix_normalisasi = [];
    $matrix_bobot_normalisasi = [];
    $nilai_utilitas_01 = [];
    $nilai_utilitas_100 = [];

    foreach ($semua_peserta as $peserta) {
        $id_pengumpulan = $peserta->id_pengumpulan;

        $data_nilai_awal[$id_pengumpulan] = [];
        $matrix_normalisasi[$id_pengumpulan] = [];
        $matrix_bobot_normalisasi[$id_pengumpulan] = [];

        $total_utilitas = 0;

        foreach ($kriteria_ids as $id_kriteria) {
            $nilai_kriteria_arr = $penilaian->where('id_pengumpulan', $id_pengumpulan)
                ->where('id_kriteria', $id_kriteria)
                ->pluck('nilai_kriteria')
                ->toArray();

            $bobot_arr = $penilaian->where('id_pengumpulan', $id_pengumpulan)
                ->where('id_kriteria', $id_kriteria)
                ->pluck('hasil_bobot_kriteria')
                ->toArray();

            $avg_nilai = count($nilai_kriteria_arr) > 0 ? array_sum($nilai_kriteria_arr) / count($nilai_kriteria_arr) : 0;
            $avg_bobot = count($bobot_arr) > 0 ? array_sum($bobot_arr) / count($bobot_arr) : 0;

            $jenis = $data_kriteria[$id_kriteria]->attribute ?? '';

            $data_nilai_awal[$id_pengumpulan][$id_kriteria] = $avg_nilai;

            // Normalisasi sesuai jenis kriteria
            if (strtolower($jenis) === 'benefit') {
                $normalisasi = ($nilai_terbesar[$id_kriteria] > 0) ? ($avg_nilai / $nilai_terbesar[$id_kriteria]) : 0;
            } elseif (strtolower($jenis) === 'cost') {
                $normalisasi = ($avg_nilai > 0) ? ($nilai_terkecil[$id_kriteria] / $avg_nilai) : 0;
            } else {
                $normalisasi = 0;
            }

            $matrix_normalisasi[$id_pengumpulan][$id_kriteria] = round($normalisasi, 4);

            $bobot_dikali_normalisasi = $avg_bobot * $normalisasi;
            $matrix_bobot_normalisasi[$id_pengumpulan][$id_kriteria] = round($bobot_dikali_normalisasi, 4);

            $total_utilitas += $bobot_dikali_normalisasi;
        }


        $nilai_utilitas_01[$id_pengumpulan] = round($total_utilitas, 4);
        $nilai_utilitas_100[$id_pengumpulan] = round($total_utilitas * 100, 2);
    }

    // Urutkan nilai utilitas 100 menurun untuk ranking
    arsort($nilai_utilitas_100);

    // Passing ke view
    return view('juri.detail', compact(
        'event', 'lomba', 'semua_peserta', 'data_kriteria',
        'data_nilai_awal', 'nilai_terbesar', 'nilai_terkecil',
        'matrix_normalisasi', 'matrix_bobot_normalisasi',
        'nilai_utilitas_01', 'nilai_utilitas_100'
    ));
}









// public function prosesAHP($id_event, $id_lomba)
//     {
//         $event = Event::findOrFail($id_event);
//         $lomba = Lomba::findOrFail($id_lomba);
        
//         $kriteria = Criterion::where('id_event', $id_event)
//                             ->where('id_lomba', $id_lomba)
//                             ->get();

//         if ($kriteria->isEmpty()) {
//             return view('admin.ahp.index', compact('event', 'lomba', 'kriteria'));
//         }

//         $bobotKriteria = $kriteria->pluck('bobot_kriteria')->toArray();
//         $jumlahKriteria = count($bobotKriteria);

//         // 1️⃣ Matriks Perbandingan Berpasangan
//         $matriksPerbandingan = [];
//         for ($i = 0; $i < $jumlahKriteria; $i++) {
//             for ($j = 0; $j < $jumlahKriteria; $j++) {
//                 $matriksPerbandingan[$i][$j] = $bobotKriteria[$i] / $bobotKriteria[$j];
//             }
//         }

//         // 2️⃣ Penjumlahan Kolom
//         $sumKolom = array_fill(0, $jumlahKriteria, 0);
//         for ($j = 0; $j < $jumlahKriteria; $j++) {
//             for ($i = 0; $i < $jumlahKriteria; $i++) {
//                 $sumKolom[$j] += $matriksPerbandingan[$i][$j];
//             }
//         }

//         // 3️⃣ Normalisasi dan bobot prioritas
//         $matriksNormalisasi = [];
//         $bobotPrioritas = [];
//         for ($i = 0; $i < $jumlahKriteria; $i++) {
//             $rowSum = 0;
//             for ($j = 0; $j < $jumlahKriteria; $j++) {
//                 $matriksNormalisasi[$i][$j] = $matriksPerbandingan[$i][$j] / $sumKolom[$j];
//                 $rowSum += $matriksNormalisasi[$i][$j];
//             }
//             $bobotPrioritas[$i] = $rowSum / $jumlahKriteria;
//         }

//         // 4️⃣ Lambda Max
//         $lambdaMax = 0;
//         for ($i = 0; $i < $jumlahKriteria; $i++) {
//             $sumRow = 0;
//             for ($j = 0; $j < $jumlahKriteria; $j++) {
//                 $sumRow += ($bobotKriteria[$j] / $bobotKriteria[$i]) * $bobotPrioritas[$j];
//             }
//             $lambdaMax += $sumRow;
//         }
//         $lambdaMax = $lambdaMax / $jumlahKriteria;

//         // 5️⃣ CI dan CR
//         $ci = ($lambdaMax - $jumlahKriteria) / ($jumlahKriteria - 1);
//         $irTable = [1=>0.00, 2=>0.00, 3=>0.58, 4=>0.90, 5=>1.12, 6=>1.24, 7=>1.32, 8=>1.41, 9=>1.45, 10=>1.49];
//         $ir = $irTable[$jumlahKriteria] ?? 1.49;
//         $cr = $ir > 0 ? $ci / $ir : 0;

//         // 6️⃣ Persentase Bobot Prioritas
//         $totalBobot = array_sum($bobotPrioritas);
//         $hasilPersentase = array_map(function ($b) use ($totalBobot) {
//             return round(($b / $totalBobot) * 100, 2);
//         }, $bobotPrioritas);

//         return view('juri.detile-AHP', compact(
//             'event', 'lomba', 'kriteria',
//             'bobotKriteria', 'matriksPerbandingan',
//             'matriksNormalisasi', 'bobotPrioritas',
//             'hasilPersentase', 'lambdaMax', 'ci', 'cr'
//         ));
//     }







public function showDetailAHP($id_lomba, $id_event)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    
    $criteria = Criterion::where('id_lomba', $id_lomba)
                 ->where('id_event', $id_event)
                 ->get();

    $n = $criteria->count();
    $matrix = [];

    // --- BANGUN MATRiks PERBANDINGAN BERPASANGAN DARI DATABASE ---
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            if ($i == $j) {
                $matrix[$i][$j] = 1;
            } elseif ($j > $i) {
                $comp = PairwiseComparison::where('id_lomba', $id_lomba)
                    ->where('id_event', $id_event)
                    ->where('criteria_a_id', $criteria[$i]->id)
                    ->where('criteria_b_id', $criteria[$j]->id)
                    ->first();

                $matrix[$i][$j] = $comp ? $comp->value : 1;
            } else {
                $matrix[$i][$j] = 1 / $matrix[$j][$i];
            }
        }
    }

    // --- HITUNG TOTAL KOLOM ---
    $colSums = [];
    for ($j = 0; $j < $n; $j++) {
        $colSums[$j] = 0;
        for ($i = 0; $i < $n; $i++) {
            $colSums[$j] += $matrix[$i][$j];
        }
    }

    // --- NORMALISASI MATRiks ---
    $normalized = [];
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            $normalized[$i][$j] = $matrix[$i][$j] / $colSums[$j];
        }
    }

    // --- HITUNG BOBOT PRIORITAS (RATA-RATA TIAP BARIS) ---
    $weights = [];
    $hasilPersentase = [];
    for ($i = 0; $i < $n; $i++) {
        $rowSum = array_sum($normalized[$i]);
        $weights[$i] = $rowSum / $n;
        $hasilPersentase[$i] = round($weights[$i] * 100, 2);
    }

    // --- HITUNG LAMBDA MAX ---
    $lambdaMax = 0;
    for ($j = 0; $j < $n; $j++) {
        $colSum = 0;
        for ($i = 0; $i < $n; $i++) {
            $colSum += $matrix[$i][$j];
        }
        $lambdaMax += $colSum * $weights[$j];
    }

    // --- HITUNG CI DAN CR ---
    $ci = ($lambdaMax - $n) / ($n - 1);
    $riTable = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.9, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];
    $ri = $riTable[$n] ?? 1.49;
    $cr = $ri == 0 ? 0 : $ci / $ri;

    return view('juri.detile-AHP', [
        'lomba' => $lomba,
        'event' => $event,
        'criteria' => $criteria,
        'matrix' => $matrix,
        'normalized' => $normalized,
        'weights' => $weights,
        'hasilPersentase' => $hasilPersentase,
        'lambdaMax' => $lambdaMax,
        'ci' => $ci,
        'cr' => $cr,
    ]);
}


    
}