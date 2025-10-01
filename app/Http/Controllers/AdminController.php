<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


use App\Models\User;
use App\Models\Event;
use App\Models\Lomba;
use App\Models\Kriteria;
use App\Models\KriteriaJuri;
use App\Models\PendaftaranPeserta;
use App\Models\PengumpulanBerkas;
use App\Models\Criterion;
use App\Models\PairwiseComparison;

class AdminController extends Controller
{

    // **Main Menu**
    public function MainMenu()
    {
        $events = Event::all(); 
        return view('admin.main-menu', compact('events')); 
    }


    // **User Role**
    public function index() {
        $users = User::where('role', '!=', 'Peserta')->orWhereNull('role')->get();
        $events = Event::all();
        return view('admin.role-user', compact('users', 'events'));
    }
    

    public function store(Request $request) {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'nullable|string|max:255',
            'event' => 'nullable|string|max:255',
            'nama' => 'nullable|string|max:255',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role, // Opsional
            'event' => $request->event, // Opsional
            'nama' => $request->nama, // Opsional
        ]);

        return redirect()->route('role-user.index')->with('success', 'User berhasil didaftarkan!');
    }

    public function updateUser(Request $request, $id) {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'nullable|string',
            'event' => 'nullable|string',
            'nama' => 'nullable|string',
        ]);
    
        $user = User::findOrFail($id);
        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'event' => $request->event,
            'nama' => $request->nama,
        ]);
    
        return redirect()->route('role-user.index')->with('success', 'User berhasil diperbarui.');
    }
    

    public function destroyUser($id) {
        $user = User::findOrFail($id);
        $user->delete();
    
        return redirect()->route('role-user.index')->with('success', 'User berhasil dihapus.');
    }
    



// *** DASHBOARD ADMIN *** //
        
    // **Dashboard**
    // public function show($id)
    // {
    //     $event = Event::findOrFail($id);
    //     $lombas = Lomba::where('id_event', $id)->get();
    //     $totalLomba = Lomba::where('id_event', $id)->count();
    //     $totalPendaftaran = PendaftaranPeserta::where('id_event', $id)->count();
    //     $totalPengumpulan = PengumpulanBerkas::where('id_event', $id)->count();
    
    //     // Hitung jumlah peserta & pengumpulan berkas untuk setiap lomba
    //     foreach ($lombas as $lomba) {
    //         $lomba->total_peserta = PendaftaranPeserta::where('id_event', $id)
    //             ->where('id_lomba', $lomba->id_lomba)
    //             ->count();
    
    //         $lomba->total_pengumpulan = PengumpulanBerkas::where('id_event', $id)
    //             ->where('id_lomba', $lomba->id_lomba)
    //             ->count();
    //     }
    
    //     return view('admin.dashboard', compact('event', 'lombas', 'totalLomba', 'totalPendaftaran', 'totalPengumpulan'));
    // }

   public function show($id)
{
    $event = Event::findOrFail($id);
    $now = \Carbon\Carbon::now();


    $lombas = Lomba::where('id_event', $id)->get();
    
    foreach ($lombas as $lomba) {
        // Update status lomba berdasarkan tanggal
        if ($lomba->tanggal_mulai_lomba && $now->lt($lomba->tanggal_mulai_lomba)) {
            $lomba->status_lomba = 'close';
        } elseif ($lomba->tanggal_akhir_lomba && $now->gt($lomba->tanggal_akhir_lomba)) {
            $lomba->status_lomba = 'close';
        } else {
            $lomba->status_lomba = 'open';
        }

        // Update status pengumpulan berdasarkan tanggal
        if ($lomba->tanggal_mulai_pengumpulan && $now->lt($lomba->tanggal_mulai_pengumpulan)) {
            $lomba->status_pengumpulan = 'close';
        } elseif ($lomba->tanggal_akhir_pengumpulan && $now->gt($lomba->tanggal_akhir_pengumpulan)) {
            $lomba->status_pengumpulan = 'close';
        } else {
            $lomba->status_pengumpulan = 'open';
        }

        // Simpan ke database
        $lomba->save();

        // Set properti sementara untuk ditampilkan di view
        $lomba->total_peserta = PendaftaranPeserta::where('id_event', $id)
            ->where('id_lomba', $lomba->id_lomba)
            ->count();

        $lomba->total_pengumpulan = PengumpulanBerkas::where('id_event', $id)
            ->where('id_lomba', $lomba->id_lomba)
            ->count();
    }

    $totalLomba = $lombas->count();
    $totalPendaftaran = PendaftaranPeserta::where('id_event', $id)->count();
    $totalPengumpulan = PengumpulanBerkas::where('id_event', $id)->count();

    return view('admin.dashboard', compact('event', 'lombas', 'totalLomba', 'totalPendaftaran', 'totalPengumpulan'));
}

    


    public function updateStatusLomba($id, $type)
{
    $lomba = Lomba::findOrFail($id);
    $now = Carbon::now(); // Tanggal sekarang
    $newDate = $now->copy()->addDays(7); // 7 hari ke depan

    if ($type === 'lomba') {
        if ($lomba->status_lomba === 'open') {
            $lomba->status_lomba = 'close';
        } else {
            $lomba->status_lomba = 'open';
            $lomba->tanggal_mulai_lomba = $now;
            $lomba->tanggal_akhir_lomba = $newDate;
        }
    } elseif ($type === 'pengumpulan') {
        if ($lomba->status_pengumpulan === 'open') {
            $lomba->status_pengumpulan = 'close';
        } else {
            $lomba->status_pengumpulan = 'open';
            $lomba->tanggal_mulai_pengumpulan = $now;
            $lomba->tanggal_akhir_pengumpulan = $newDate;
        }
    } elseif ($type === 'pengumuman') {
        if ($lomba->status_pengumuman === 'open') {
            $lomba->status_pengumuman = 'close';
        } else {
            $lomba->status_pengumuman = 'open';
        }
    }

    // Update timestamps
    $lomba->updated_at = $now;
    if (!$lomba->created_at) {
        $lomba->created_at = $now;
    }

    $lomba->save();

    return redirect()->route('dashboard.show', ['id' => $lomba->id_event])
        ->with('success', 'Status berhasil diperbarui!');
}



    


// *** EVENT *** //
    // **Create Event Super Admin**
    // public function CreateEvent()
    // {
    //     return view('admin.event-create'); 
    // }


    public function IndexEvent()
    {
        $events = Event::all();

        foreach ($events as $event) {
            $today = Carbon::today();
            $tanggalMulai = Carbon::parse($event->tanggal_mulai_event);
            $tanggalSelesai = Carbon::parse($event->tanggal_selesai_event);

            if ($today->lt($tanggalMulai)) {
                $statusEvent = 'belum mulai';
            } elseif ($today->between($tanggalMulai, $tanggalSelesai)) {
                $statusEvent = 'sedang berlangsung';
            } else {
                $statusEvent = 'sudah selesai';
            }

            if ($event->status_event !== $statusEvent) {
                $event->update([
                    'status_event' => $statusEvent,
                ]);
            }
        }

        $updatedEvents = Event::all();

        $admins = User::whereIn('role', ['Admin', 'Juri'])->get();

        return view('admin.event-create', compact('updatedEvents', 'admins', 'events'));
    }


    // public function IndexEvent()
    // {
    //     $events = Event::all();
    //     $admins = User::whereIn('role', ['Admin', 'Juri'])->get(); // Ambil hanya user dengan role Admin atau Juri
    //     dd($events);
        
        
    //     return view('admin.event-create', compact('events', 'admins'));
    // }
    
    public function StoreEvent(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'gambar_logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'deskripsi_event' => 'nullable|string',
            'tanggal_mulai_event' => 'required|date',
            'tanggal_selesai_event' => 'required|date|after_or_equal:tanggal_mulai_event',
            'buku_panduan' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'file_opsional_1' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'file_opsional_2' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'nama_admin' => 'required|string|max:255',
            'fee' => 'nullable|integer'
        ]);

        $gambar_logo = $request->hasFile('gambar_logo') ? $request->file('gambar_logo')->store('logos', 'public') : null;
        $buku_panduan = $request->hasFile('buku_panduan') ? $request->file('buku_panduan')->store('guides', 'public') : null;
        $file_opsional_1 = $request->hasFile('file_opsional_1') ? $request->file('file_opsional_1')->store('files', 'public') : null;
        $file_opsional_2 = $request->hasFile('file_opsional_2') ? $request->file('file_opsional_2')->store('files', 'public') : null;


        // Tentukan status event berdasarkan tanggal
        $today = Carbon::today();
        $tanggalMulai = Carbon::parse($request->tanggal_mulai_event);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai_event);

        if ($today->lt($tanggalMulai)) {
            $status_event = 'belum mulai';
        } elseif ($today->between($tanggalMulai, $tanggalSelesai)) {
            $status_event = 'sedang berlangsung';
        } else {
            $status_event = 'sudah selesai';
        }

        
        Event::create([
            'nama_event' => $request->nama_event,
            'gambar_logo' => $gambar_logo,
            'deskripsi_event' => $request->deskripsi_event,
            'tanggal_mulai_event' => $request->tanggal_mulai_event,
            'tanggal_selesai_event' => $request->tanggal_selesai_event,
            'status_event' => $status_event,
            'buku_panduan' => $buku_panduan,
            'file_opsional_1' => $file_opsional_1,
            'file_opsional_2' => $file_opsional_2,
            'nama_admin' => $request->nama_admin,
            'fee' => $request->fee
        ]);

        return redirect()->route('event-create.IndexEvent')->with('success', 'Event berhasil ditambahkan!');
    }

    
    
    // public function EditEvent()
    // {
    //     return view('admin.event-edit'); 
    // }

    // **Edit Event Admin**
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.event-edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, $id)
{
    $event = Event::findOrFail($id);

    // Upload logo jika ada perubahan
    if ($request->hasFile('gambar_logo')) {
        if ($event->gambar_logo) {
            Storage::delete('public/' . $event->gambar_logo);
        }
        $logoPath = $request->file('gambar_logo')->store('logos', 'public');
        $event->gambar_logo = $logoPath;
    }

    if ($request->hasFile('buku_panduan')) {
        if ($event->buku_panduan) {
            Storage::delete('public/' . $event->buku_panduan);
        }
        $bukuPanduanPath = $request->file('buku_panduan')->store('guides', 'public');
        $event->buku_panduan = $bukuPanduanPath;
    }

    if ($request->hasFile('file_opsional_1')) {
        $filePath = $request->file('file_opsional_1')->store('files', 'public');
        $event->file_opsional_1 = $filePath;
    }
    
     // Cek status berdasarkan tanggal
     $today = Carbon::today();
     $tanggalMulai = Carbon::parse($request->tanggal_mulai_event);
     $tanggalSelesai = Carbon::parse($request->tanggal_selesai_event);
 
     if ($today->lt($tanggalMulai)) {
         $statusEvent = 'belum mulai';
     } elseif ($today->between($tanggalMulai, $tanggalSelesai)) {
         $statusEvent = 'sedang berlangsung';
     } else {
         $statusEvent = 'sudah selesai';
     }

    // Update data di database
    $event->update([
        'nama_event' => $request->nama_event,
        'deskripsi_event' => $request->deskripsi_event,
        'tanggal_mulai_event' => $request->tanggal_mulai_event,
        'tanggal_selesai_event' => $request->tanggal_selesai_event,
        'status_event' => $statusEvent,
        'gambar_logo' => $event->gambar_logo, 
        'buku_panduan' => $event->buku_panduan,
        'file_opsional_1' => $fileOpsional1 ?? $event->file_opsional_1,
    ]);
    // dd($event);
    return redirect()->route('dashboard.show', ['id' => $event->id])->with('success', 'Event berhasil diperbarui.');
}


public function updateEvent(UpdateEventRequest $request, $id) {
    $event = Event::findOrFail($id);

    // Upload logo jika ada perubahan
    if ($request->hasFile('gambar_logo')) {
        if ($event->gambar_logo) {
            Storage::delete('public/' . $event->gambar_logo);
        }
        $event->gambar_logo = $request->file('gambar_logo')->store('logos', 'public');
    }

    if ($request->hasFile('buku_panduan')) {
        if ($event->buku_panduan) {
            Storage::delete('public/' . $event->buku_panduan);
        }
        $event->buku_panduan = $request->file('buku_panduan')->store('guides', 'public');
    }

    if ($request->hasFile('file_opsional_1')) {
        $event->file_opsional_1 = $request->file('file_opsional_1')->store('files', 'public');
    }

    // Assign field biasa
    $event->nama_event = $request->nama_event;
    $event->deskripsi_event = $request->deskripsi_event;
    $event->tanggal_mulai_event = $request->tanggal_mulai_event;
    $event->tanggal_selesai_event = $request->tanggal_selesai_event;
    
     // Set status_event otomatis berdasarkan tanggal
    $today = Carbon::today();
    $mulai = Carbon::parse($request->tanggal_mulai_event);
    $selesai = Carbon::parse($request->tanggal_selesai_event);

    if ($today->lt($mulai)) {
        $event->status_event = 'belum mulai';
    } elseif ($today->between($mulai, $selesai)) {
        $event->status_event = 'sedang berlangsung';
    } else {
        $event->status_event = 'sudah selesai';
    }

    $event->save(); // Simpan perubahan

    return redirect()->route('event-create.IndexEvent')->with('success', 'Event berhasil diperbarui.');
}



public function destroyEvent($id) {
    $event = Event::findOrFail($id);
    $event->delete();

    return redirect()->route('event-create.IndexEvent')->with('success', 'Event berhasil dihapus.');
}



public function updateStatusEvent($id)
{
    $event = Event::findOrFail($id);
    $now = Carbon::now(); // Tanggal sekarang

    // Cek apakah event sudah mulai, sedang berlangsung, atau sudah selesai
    if ($now->lt(Carbon::parse($event->tanggal_mulai_event))) {
        // Event belum mulai
        $event->status_event = 'belum mulai';
    } elseif ($now->between(Carbon::parse($event->tanggal_mulai_event), Carbon::parse($event->tanggal_selesai_event))) {
        // Event sedang berlangsung
        $event->status_event = 'sedang berlangsung';
    } elseif ($now->gt(Carbon::parse($event->tanggal_selesai_event))) {
        // Event sudah selesai
        $event->status_event = 'sudah selesai';
    }

    // Update status event di database
    $event->save();

    // Redirect dengan pesan sukses
    return back()->with('success', 'Status event berhasil diperbarui!');

}







// *** LOMBA *** //

    // **Create Lomba Admin**
    public function CreateLomba($id_event)
    {
        $event = Event::findOrFail($id_event);
        $juriList = User::where('role', 'Juri')
        ->where('event', $id_event)
        ->pluck('username', 'id');
        $lombaList = Lomba::where('id_event', $id_event)->pluck('nama_lomba', 'id_lomba'); // Ambil daftar lomba dalam event
        
        return view('admin.lomba-create', compact('event', 'juriList','lombaList'));
    }

    public function StoreLomba(Request $request, $id_event)
    {
        $request->validate([
            'nama_lomba' => 'required|string|max:255',
            'deskripsi_lomba' => 'nullable|string',
            'babak' => 'required|string|max:255',
            'tanggal_mulai_lomba' => 'required|date',
            'tanggal_akhir_lomba' => 'required|date|after_or_equal:tanggal_mulai_lomba',
            'tanggal_mulai_pengumpulan' => 'required|date',
            'tanggal_akhir_pengumpulan' => 'required|date|after_or_equal:tanggal_mulai_pengumpulan',
            'turunan_lomba' => 'nullable|string',
            'buku_panduan' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'file_1' => 'nullable|file|max:2048',
            'file_2' => 'nullable|file|max:2048',
            'pilih_juri' => 'required|string',
            'pilih_juri_opsional_1' => 'nullable|string',
            'pilih_juri_opsional_2' => 'nullable|string',
            'jumlah_pemenang' => 'nullable|integer',
            'tanggal_pengumuman' => 'required|date',
            'fee' => 'nullable|integer',
        ]);

        $lomba = new Lomba();
        $lomba->id_event = $id_event;
        $lomba->nama_lomba = $request->nama_lomba;
        $lomba->deskripsi_lomba = $request->deskripsi_lomba;
        $lomba->babak = $request->babak;
        $lomba->tanggal_mulai_lomba = $request->tanggal_mulai_lomba;
        $lomba->tanggal_akhir_lomba = $request->tanggal_akhir_lomba;
        $lomba->tanggal_mulai_pengumpulan = $request->tanggal_mulai_pengumpulan;
        $lomba->tanggal_akhir_pengumpulan = $request->tanggal_akhir_pengumpulan;
        $lomba->turunan_lomba = $request->turunan_lomba;
        $lomba->status_lomba = 'close';
        $lomba->status_pengumpulan = 'close';
        $lomba->status_pengumuman = 'close';
        $lomba->pilih_juri = $request->pilih_juri;
        $lomba->pilih_juri_opsional_1 = $request->pilih_juri_opsional_1;
        $lomba->pilih_juri_opsional_2 = $request->pilih_juri_opsional_2;
        $lomba->jumlah_pemenang = $request->jumlah_pemenang;
        $lomba->tanggal_pengumuman = $request->tanggal_pengumuman;
        $lomba->fee = $request->fee;

        if ($request->hasFile('buku_panduan')) {
            $lomba->buku_panduan = $request->file('buku_panduan')->store('buku_panduan');
        }
        if ($request->hasFile('file_1')) {
            $lomba->file_1 = $request->file('file_1')->store('files_lomba');
        }
        if ($request->hasFile('file_2')) {
            $lomba->file_2 = $request->file('file_2')->store('files_lomba');
        }

        $lomba->save();

        return redirect()->route('dashboard.show', ['id' => $id_event])->with('success', 'Lomba berhasil dibuat!');
    }


    // **Edit Lomba Admin**
    public function EditLomba($id_event, $id_lomba)
    {
        $lomba = Lomba::findOrFail($id_lomba);
        $event = Event::findOrFail($id_event);
        // $juriList = User::where('role', 'Juri')->pluck('username', 'id'); // Ambil juri
        $juriList = User::where('role', 'Juri')
        ->where('event', $id_event)
        ->pluck('username', 'id');

        return view('admin.lomba-edit', compact('event', 'lomba', 'juriList'));
    }

    public function UpdateLomba(Request $request, $id_event, $id_lomba)
    {
        $request->validate([
            'nama_lomba' => 'required|string|max:255',
            'deskripsi_lomba' => 'nullable|string',
            'babak' => 'required|string',
            'tanggal_mulai_lomba' => 'required|date',
            'tanggal_akhir_lomba' => 'required|date',
            'tanggal_mulai_pengumpulan' => 'required|date',
            'tanggal_akhir_pengumpulan' => 'required|date',
            'turunan_lomba' => 'nullable|string',
            'pilih_juri' => 'required|string',
            'pilih_juri_opsional_1' => 'nullable|string',
            'pilih_juri_opsional_2' => 'nullable|string',
            'buku_panduan' => 'nullable|file|mimes:pdf.doc.docx|max:2048',
            'jumlah_pemenang' => 'nullable|integer',
            'tanggal_pengumuman' => 'required|date',
            'fee' => 'nullable|integer',
        ]);
    
        $lomba = Lomba::where('id_lomba', $id_lomba)->firstOrFail();
        $lomba->update($request->except('buku_panduan'));
    
        if ($request->hasFile('buku_panduan')) {
            $file = $request->file('buku_panduan');
            $path = $file->store('buku_panduan', 'public');
            $lomba->buku_panduan = $path;
        }
    
        $lomba->save();
    
        return redirect()->route('dashboard.show', ['id' => $id_event])->with('success', 'Lomba berhasil diperbarui!');
    }
    
    public function ReadLomba($id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
        
        // Ambil data pendaftaran yang sesuai dengan id_event dan id_lomba
        $pendaftaran = PendaftaranPeserta::where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->get()
                        ->map(function ($data) {
                            $data->anggota_tim = json_decode($data->anggota_tim, true) ?? [];
                            $data->email_anggota = json_decode($data->email_anggota, true) ?? [];
                            $data->foto_anggota = json_decode($data->foto_anggota, true) ?? [];
                            return $data;
                        });

        // Ambil data pengumpulan yang sesuai dengan id_event dan id_lomba
        $pengumpulan = PengumpulanBerkas::where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->get()
                        ->map(function ($upload) {
                            $upload->file_berkas_lomba = json_decode($upload->file_berkas_lomba, true) ?? [];
                            return $upload;
                        });

        return view('admin.lomba-read', compact('event', 'lomba', 'pendaftaran', 'pengumpulan'));
    }


    public function updateStatusPendaftaran(Request $request, $id)
{
    $pendaftaran = PendaftaranPeserta::where('id_pendaftaran', $id)->firstOrFail();
    $pendaftaran->status = $request->status;
    $pendaftaran->save();

    return response()->json(['success' => 'Status Pendaftaran berhasil diperbarui!']);
}

public function updateStatusPengumpulan(Request $request, $id)
{
    $pengumpulan = PengumpulanBerkas::where('id_pengumpulan', $id)->firstOrFail();
    $pengumpulan->status = $request->status;
    $pengumpulan->save();

    return response()->json(['success' => 'Status Pengumpulan berhasil diperbarui!']);
}


// public function updateStatusPengumuman(Request $request, $id)
// {
//     $pengumpulan = PengumpulanBerkas::where('id_pengumpulan', $id)->firstOrFail();
//     $pengumpulan->status = $request->status;
//     $pengumpulan->save();

//     return response()->json(['success' => 'Status Pengumpulan berhasil diperbarui!']);
// }



    
// Hapus Lomba
public function destroy($id_event, $id_lomba)
{
    $lomba = Lomba::where('id_event', $id_event)->where('id_lomba', $id_lomba)->first();

    if (!$lomba) {
        return redirect()->back()->with('error', 'Lomba tidak ditemukan.');
    }

    $lomba->delete();

    return redirect()->route('dashboard.show', ['id' => $id_event])->with('success', 'Lomba berhasil dihapus.');
}

    


    



// *** KRITERIA *** //

    // **Read Lomba Admin & Kriteria**    
    public function IndexKriteria($id_event, $id_lomba)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
        
        $kriterias = KriteriaJuri::where('id_event', $id_event)
                    ->where('id_lomba', $id_lomba)
                    ->get();
        
        // Ambil semua kriteria yang sesuai dengan id_event dan id_lomba
        $kriteria = Kriteria::where('id_event', $id_event)
                            ->where('id_lomba', $id_lomba)
                            ->get();
    
        if ($kriteria->isEmpty()) {
            return view('admin.kriteria-crud', compact('event', 'lomba', 'kriteria'));
        }
    
        // 1️⃣ Ambil bobot kriteria dan buat array
        $bobotKriteria = $kriteria->pluck('bobot_kriteria')->toArray();
        $jumlahKriteria = count($bobotKriteria);
    
        // 2️⃣ Buat matriks perbandingan berpasangan
        $matriksPerbandingan = [];
        for ($i = 0; $i < $jumlahKriteria; $i++) {
            for ($j = 0; $j < $jumlahKriteria; $j++) {
                $matriksPerbandingan[$i][$j] = $bobotKriteria[$i] / $bobotKriteria[$j];
            }
        }
    
        // 3️⃣ Normalisasi matriks kolom
        $sumKolom = array_fill(0, $jumlahKriteria, 0);
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            for ($i = 0; $i < $jumlahKriteria; $i++) {
                $sumKolom[$j] += $matriksPerbandingan[$i][$j];
            }
        }
    
        // 4️⃣ Hitung bobot prioritas (eigenvector)
        $bobotPrioritas = array_fill(0, $jumlahKriteria, 0);
        for ($i = 0; $i < $jumlahKriteria; $i++) {
            for ($j = 0; $j < $jumlahKriteria; $j++) {
                $matriksPerbandingan[$i][$j] /= $sumKolom[$j];
            }
            $bobotPrioritas[$i] = array_sum($matriksPerbandingan[$i]) / $jumlahKriteria;
        }
    
        // 5️⃣ Hitung λ_max
        $lambdaMax = 0;
        for ($i = 0; $i < $jumlahKriteria; $i++) {
            $sumRow = 0;
            for ($j = 0; $j < $jumlahKriteria; $j++) {
                $sumRow += ($bobotKriteria[$j] / $bobotKriteria[$i]) * $bobotPrioritas[$j];
            }
            $lambdaMax += $sumRow;
        }
        $lambdaMax = $lambdaMax / $jumlahKriteria;
    
        // 6️⃣ Hitung CI dan CR
        $ci = ($lambdaMax - $jumlahKriteria) / ($jumlahKriteria - 1);
        $irTable = [1=>0.00, 2=>0.00, 3=>0.58, 4=>0.90, 5=>1.12, 6=>1.24, 7=>1.32, 8=>1.41, 9=>1.45, 10=>1.49];
        $ir = $irTable[$jumlahKriteria] ?? 1.49;
        $cr = $ir > 0 ? $ci / $ir : 0;
    
        // 7️⃣ Konversi bobot prioritas ke persentase
        $totalBobot = array_sum($bobotPrioritas);
        $hasilBobotKriteria = [];
        foreach ($bobotPrioritas as $index => $bobot) {
            $hasilBobotKriteria[$index] = round(($bobot / $totalBobot) * 100, 2);
        }
    
        // 8️⃣ Simpan hasil bobot ke database
        foreach ($kriteria as $index => $item) {
            $item->hasil_bobot_kriteria = $hasilBobotKriteria[$index] ?? 0;
            $item->save();
        }
    
        // Kirim data ke view
        return view('admin.kriteria-crud', compact('event', 'lomba', 'kriteria', 'kriterias', 'lambdaMax', 'ci', 'cr'));
    }
    


    public function StoreKriteria(Request $request, $id_event, $id_lomba)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'deskripsi_kriteria' => 'nullable|string',
            'bobot_kriteria' => 'required|in:1,3,5,7,9',
            'jenis_kriteria' => 'required|in:Cost,Benefit',
        ]);

        Kriteria::create([
            'id_event' => $id_event,
            'id_lomba' => $id_lomba,
            'nama_kriteria' => $request->nama_kriteria,
            'deskripsi_kriteria' => $request->deskripsi_kriteria,
            'bobot_kriteria' => $request->bobot_kriteria,
            'jenis_kriteria' => $request->jenis_kriteria,
            'hasil_bobot_kriteria' => null,
        ]);

        return redirect()->route('lomba.kriteria', ['id_event' => $id_event, 'id_lomba' => $id_lomba])->with('success', 'Kriteria berhasil diperbarui!');
    }



    
    public function showKriteria($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event);
    $lomba = Lomba::findOrFail($id_lomba);
    // Ambil data juri
    $juriList = User::where('role', 'Juri')->pluck('username', 'id');
    
    // Ambil kriteria yang sesuai dengan id_event dan id_lomba
    $kriteria = Kriteria::where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->get();

    // Periksa apakah ada kriteria
    if ($kriteria->isEmpty()) {
        return view('admin.kriteria-crud', compact('event', 'lomba', 'kriteria'));
    }

    // Ambil bobot kriteria dan kriteria lainnya
    $bobotKriteria = $kriteria->pluck('bobot_kriteria')->toArray();
    $jumlahKriteria = count($bobotKriteria);

    // 1️⃣ Matriks Perbandingan Berpasangan
    $matriksPerbandingan = [];
    for ($i = 0; $i < $jumlahKriteria; $i++) {
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            if ($i == $j) {
                $matriksPerbandingan[$i][$j] = 1;  // Jika baris dan kolom sama, perbandingan adalah 1
            } else {
                $matriksPerbandingan[$i][$j] = $bobotKriteria[$i] / $bobotKriteria[$j];
            }
        }
    }

    // 2️⃣ Normalisasi Matriks Perbandingan
    $sumKolom = array_fill(0, $jumlahKriteria, 0);
    for ($j = 0; $j < $jumlahKriteria; $j++) {
        for ($i = 0; $i < $jumlahKriteria; $i++) {
            $sumKolom[$j] += $matriksPerbandingan[$i][$j];
        }
    }

    // 3️⃣ Hitung Bobot Prioritas
    $bobotPrioritas = array_fill(0, $jumlahKriteria, 0);
    for ($i = 0; $i < $jumlahKriteria; $i++) {
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $matriksPerbandingan[$i][$j] /= $sumKolom[$j];
        }
        $bobotPrioritas[$i] = array_sum($matriksPerbandingan[$i]) / $jumlahKriteria;
    }

    // 4️⃣ Konversi Bobot Prioritas menjadi Persen
    $totalBobot = array_sum($bobotPrioritas);
    $hasilBobotKriteria = [];
    foreach ($bobotPrioritas as $index => $bobot) {
        $hasilBobotKriteria[$index] = round(($bobot / $totalBobot) * 100, 2);
    }

    // Tambahkan hasil bobot kriteria ke masing-masing objek dan simpan ke database
    foreach ($kriteria as $index => $item) {
        $item->hasil_bobot_kriteria = $hasilBobotKriteria[$index] ?? 0;
        $item->save(); // Simpan perubahan ke database
    }

    // Kembalikan ke tampilan
    return view('admin.kriteria-crud', compact('event', 'lomba', 'kriteria', 'juriList'));
}


    public function showUpdateKriteria($id_event, $id_lomba, $id_kriteria)
    {
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
        $kriteria = Kriteria::findOrFail($id_kriteria);
        return view('lomba.edit-kriteria', compact('lomba', 'kriteria', 'id_event', 'id_lomba'));
    }

    public function updateKriteria(Request $request, $id_event, $id_lomba, $id_kriteria)
    {
        $validated = $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'deskripsi_kriteria' => 'nullable|string',
            'bobot_kriteria' => 'required|in:1,3,5,7,9',
            'jenis_kriteria' => 'required|in:Cost,Benefit',
        ]);

        $kriteria = Kriteria::findOrFail($id_kriteria);
        $kriteria->update([
            'nama_kriteria' => $request->nama_kriteria,
            'deskripsi_kriteria' => $request->deskripsi_kriteria,
            'bobot_kriteria' => $request->bobot_kriteria,
            'jenis_kriteria' => $request->jenis_kriteria,
        ]);

        return redirect()->route('lomba.kriteria', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
                        ->with('success', 'Kriteria berhasil diperbarui!');
    }

//Hapus Kriteria
public function DestroyKriteria($id_event, $id_lomba, $id_kriteria)
{
    $kriteria = Kriteria::where('id_event', $id_event)
                        ->where('id_lomba', $id_lomba)
                        ->where('id_kriteria', $id_kriteria)
                        ->first();

    if (!$kriteria) {
        return redirect()->back()->with('error', 'Kriteria tidak ditemukan.');
    }

    $kriteria->delete();

    return redirect()->route('lomba.kriteria', ['id_event' => $id_event, 'id_lomba' => $id_lomba])
                     ->with('success', 'Kriteria berhasil dihapus.');
}




public function IndexBabak($id_event, $id_lomba)
{
    $event = Event::findOrFail($id_event); // Ambil data event berdasarkan ID
    $lombaBaru = Lomba::findOrFail($id_lomba);

    // Ambil lomba sebelumnya berdasarkan turunan_lomba
    $lombaSebelumnya = Lomba::where('id_lomba', $lombaBaru->turunan_lomba)->first();

    if (!$lombaSebelumnya) {
        return view('admin.babak-peserta', compact('lombaBaru', 'event'))
               ->with('warning', 'Tidak ada babak sebelumnya.');
    }

    // Ambil daftar peserta dari lomba sebelumnya
    $pesertaSebelumnya = PendaftaranPeserta::where('id_lomba', $lombaSebelumnya->id_lomba)->get();

    return view('admin.babak-peserta', compact('event', 'lombaSebelumnya', 'lombaBaru', 'pesertaSebelumnya'));
}




public function StoreBabak(Request $request, $id_lomba_baru)
{
    $request->validate([
        'peserta_lolos' => 'required|array',
        'peserta_lolos.*' => 'exists:pendaftaran_peserta,id_pendaftaran'
    ]);

    $id_event = PendaftaranPeserta::findOrFail($request->peserta_lolos[0])->id_event;

    DB::beginTransaction();
    try {
        // Ambil nama lomba baru
        $lombaBaru = Lomba::findOrFail($id_lomba_baru);
        $namaLombaBaru = $lombaBaru->nama_lomba; // Pastikan di tabel Lomba ada kolom nama_lomba

        foreach ($request->peserta_lolos as $id_pendaftaran) {
            $peserta = PendaftaranPeserta::findOrFail($id_pendaftaran);

            // Salin data peserta ke babak selanjutnya dengan id_lomba yang baru
            PendaftaranPeserta::create([
                'id_user' => $peserta->id_user,
                'id_event' => $peserta->id_event,
                'id_lomba' => $id_lomba_baru, // Masukkan ke babak baru
                'nama_tim' => $peserta->nama_tim,
                'email_ketua' => $peserta->email_ketua,
                'no_telp_ketua' => $peserta->no_telp_ketua, // Tambahkan nomor telepon ketua
                'jumlah_tim' => $peserta->jumlah_tim,
                'institusi' => $peserta->institusi,
                'status' => 'DiVerifikasi', // Bisa diubah sesuai kebutuhan
                'anggota_tim' => $peserta->anggota_tim,
                'email_anggota' => $peserta->email_anggota,
                'foto_anggota' => $peserta->foto_anggota,
                'bukti_transfer' => $peserta->bukti_transfer, // Tambahkan bukti transfer
                'lomba_diikuti' => $namaLombaBaru, // Ganti dengan nama lomba baru
            ]);
        }

        DB::commit();
        return redirect()->route('dashboard.show', ['id' => $id_event])->with('success', 'Peserta berhasil ditambahkan ke babak selanjutnya!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('dashboard.show', ['id' => $id_event])->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}


    

    // **Logout**
    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
















public function ahpIndex($id_lomba, $id_event)
    {
        
        $event = Event::findOrFail($id_event);
        $lomba = Lomba::findOrFail($id_lomba);
       $criteria = Criterion::where('id_lomba', $id_lomba)
                     ->where('id_event', $id_event)
                     ->get();


        $n = $criteria->count();
        $matrix = [];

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

        // Hitung normalisasi dan bobot
        $colSums = [];
        for ($j = 0; $j < $n; $j++) {
            $colSums[$j] = 0;
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        $normalized = [];
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / $colSums[$j];
                $rowSum += $normalized[$i][$j];
            }
            $weights[$i] = $rowSum / $n;

            // Tambahkan update ke database
            $criteria[$i]->weight = $weights[$i];
            $criteria[$i]->save();
        }


        return view('admin.ahp', [
            'criteria' => $criteria,
            'matrix' => $matrix,
            'normalized' => $normalized,
            'weights' => $weights,
            'id_lomba' => $id_lomba,
            'id_event' => $id_event, 
            'event' => $event,
            'lomba' => $lomba,
            'weight' => $weights,
        ]);
    }

    public function storeCriteria(Request $request)
    {
        $request->validate([
            'id_lomba' => 'required|integer',
            'id_event' => 'required|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'attribute' => 'nullable|string',
        ]);

        $criterion = Criterion::create([
            'id_lomba' => $request->id_lomba,
            'id_event' => $request->id_event,
            'name' => $request->name,
            'description' => $request->description,
            'attribute' => $request->attribute,
        ]);

        // return response()->json(['success' => true, 'criterion' => $criterion]);
        return redirect()->route('admin.ahp.index', [
            'id_event' => $criterion->id_event, 
            'id_lomba' => $criterion->id_lomba
        ])->with('success', 'Kriteria berhasil diperbarui!');

    }

  public function storeComparison(Request $request)
{
    $request->validate([
        'id_lomba' => 'required|integer',
        'id_event' => 'required|integer',
        'criteria_a_id' => 'required|exists:criteria,id',
        'criteria_b_id' => 'required|exists:criteria,id|different:criteria_a_id',
        'value' => 'required|numeric|max:9',
    ]);

    // Replace comma to dot just in case user inputs like "0,3333"
    $rawValue = str_replace(',', '.', $request->value);
    $floatValue = number_format((float)$rawValue, 4, '.', '');  // format to 4 decimal places

    Log::info('Storing comparison value:', ['raw' => $request->value, 'cleaned' => $floatValue]);

    $comparison = PairwiseComparison::updateOrCreate(
        [
            'id_lomba' => $request->id_lomba,
            'id_event' => $request->id_event,
            'criteria_a_id' => $request->criteria_a_id,
            'criteria_b_id' => $request->criteria_b_id,
        ],
        ['value' => $floatValue]
    );

    return response()->json(['success' => true, 'comparison' => $comparison]);
}



    public function editCriteria($id_event, $id_lomba, $id_kriteria)
{
    $criterion = Criterion::findOrFail($id_kriteria);
    return response()->json($criterion);
}

public function updateCriteria(Request $request, $id_event, $id_lomba, $id_kriteria)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'attribute' => 'required|string|in:Cost,Benefit',
    ]);

    $criterion = Criterion::findOrFail($id_kriteria);
    $criterion->update([
        'name' => $request->name,
        'description' => $request->description,
        'attribute' => $request->attribute,
    ]);

    return redirect()->back()->with('success', 'Kriteria berhasil diperbarui.');
}

}