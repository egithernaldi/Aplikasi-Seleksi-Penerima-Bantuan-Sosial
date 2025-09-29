<?php

namespace App\Http\Controllers;

use App\Models\Korong;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;


class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return view('content.profile.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $korongs = Korong::all();
        return view('content.profile.create', compact('korongs'));
    }

    /**
     * Validate unique status = 2 for each role
     */
    private function validateUniqueActiveStatus($role, $id_korong = null, $excludeUserId = null)
    {
        // Untuk role selain Wali Korong, cek apakah sudah ada user dengan status = 2
        if ($role !== 'Wali Korong') {
            $existingActiveUser = User::where('role', $role)
                ->where('status', 2);
            
            if ($excludeUserId) {
                $existingActiveUser->where('id', '!=', $excludeUserId);
            }
            
            if ($existingActiveUser->exists()) {
                return [
                    'valid' => false,
                    'message' => "Sudah ada user dengan role '{$role}' yang memiliki status aktif (status = 2). Hanya boleh ada satu user aktif per role."
                ];
            }
        } else {
            // Untuk role Wali Korong, cek berdasarkan id_korong
            if (!$id_korong) {
                return [
                    'valid' => false,
                    'message' => 'ID Korong wajib diisi untuk role Wali Korong.'
                ];
            }

            $existingActiveWaliKorong = User::where('role', 'Wali Korong')
                ->where('id_korong', $id_korong)
                ->where('status', 2);
            
            if ($excludeUserId) {
                $existingActiveWaliKorong->where('id', '!=', $excludeUserId);
            }
            
            if ($existingActiveWaliKorong->exists()) {
                $korong = Korong::find($id_korong);
                $korongName = $korong ? $korong->nama_korong : 'Unknown';
                
                return [
                    'valid' => false,
                    'message' => "Sudah ada Wali Korong aktif untuk korong '{$korongName}'."
                ];
            }
        }

        return ['valid' => true];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email|max:30',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Sekretaris Nagari,Wali Nagari,Wali Korong,Kasi Kesejahteraan',
            'telepon' => 'required|string|max:15',
            'alamat' => 'required|string|max:30',
            'ttd' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'ttd.required' => 'Tanda Tangan harus diunggah.',
            'ttd.image' => 'File yang diunggah harus berupa gambar.',
            'ttd.mimes' => 'Tanda Tangan harus dalam format JPEG, JPG, atau PNG.',
            'ttd.max' => 'Ukuran Tanda Tangan maksimal adalah 2MB.',
        ]);

        // Validasi id_korong untuk Wali Korong
        if ($request->role === 'Wali Korong') {
            $request->validate([
                'id_korong' => 'required|exists:korong,id'
            ], [
                'id_korong.required' => 'ID Korong wajib diisi untuk role Wali Korong.',
                'id_korong.exists' => 'Korong yang dipilih tidak valid.'
            ]);
        }

        // Validasi status aktif hanya jika status = 2
        if ($request->status == 2) {
            $validation = $this->validateUniqueActiveStatus(
                $request->role,
                $request->role === 'Wali Korong' ? $request->id_korong : null
            );

            if (!$validation['valid']) {
                return back()->withErrors(['status' => $validation['message']])->withInput();
            }
        }

        // Generate custom ID: usr-YYMMDD-NNNN
        $customId = DB::transaction(function () {
            $today = now()->format('ymd'); // Format: 250513
            $todayDate = now()->format('Y-m-d'); // Format: 2025-05-13

            // Hitung jumlah user untuk hari ini (dengan kunci)
            $counter = User::lockForUpdate()
                ->whereDate('created_at', $todayDate)
                ->count() + 1;

            // Format ID
            return sprintf('usr-%s-%04d', $today, $counter);
        });

        // Create new user
        $user = new User();
        $user->id = $customId; // Set custom ID
        $user->nama = $request->input('nama');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->role = $request->input('role');
        $user->telepon = $request->input('telepon');
        $user->alamat = $request->input('alamat');
        $user->id_korong = $request->input('role') === 'Wali Korong' ? $request->input('id_korong') : null;
        $user->theme = 'light';
        $user->status = 0;

        // Handle image file upload
        if ($request->hasFile('ttd')) {
            $ttd = $request->file('ttd');
            $ttdPath = $ttd->store('images/users');
            $user->ttd = basename($ttdPath);
        }

        // Save user
        $user->save();

        return redirect()->route('profile-index')->with('success', 'Data Pengguna Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function tema(Request $request)
    {
        $theme = $request->input('theme');

        if (in_array($theme, ['light', 'dark'])) {
            $user = Auth::user();
            $user->theme = $theme;
            $user->save();

            return response()->json([
                'success' => true,
                'theme' => $theme
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid theme'
        ], 400);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::findorfail($id);
        $korongs = Korong::all();
        return view('content.profile.edit', compact('users', 'korongs'));
    }

    public function editprofile()
    {
        $users = Auth::user();
        $korongs = Korong::all();
        return view('content.profile.show', compact('users', 'korongs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
        $rules = [
            'email' => 'required|email|unique:users,email,' . $id . ',id|max:30',
            'password' => 'nullable|string|min:6',
            'password2' => 'nullable|same:password',
            'old_password' => 'required_with:password|nullable',
            'role' => 'required|in:Sekretaris Nagari,Wali Nagari,Wali Korong,Kasi Kesejahteraan',
            'telepon' => 'required|string|max:15',
            'alamat' => 'required|string|max:30',
            'status' => 'required|in:0,1,2',
            'ttd' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        // Validasi id_korong untuk Wali Korong
        if ($request->role === 'Wali Korong') {
            $rules['id_korong'] = 'required|exists:korong,id';
        } else {
            $rules['id_korong'] = 'nullable';
        }

        $messages = [
            'ttd.image' => 'File yang diunggah harus berupa gambar.',
            'ttd.mimes' => 'Tanda Tangan harus dalam format JPEG, JPG, atau PNG.',
            'ttd.max' => 'Ukuran Tanda Tangan maksimal adalah 2MB.',
            'old_password.required_with' => 'Password lama wajib diisi jika mengubah password.',
            'password2.same' => 'Konfirmasi password tidak cocok.',
            'id_korong.required' => 'ID Korong wajib diisi untuk role Wali Korong.',
            'id_korong.exists' => 'Korong yang dipilih tidak valid.'
        ];

        $request->validate($rules, $messages);

        // Cari user berdasarkan ID
        $user = User::findOrFail($id);

        // Validasi status aktif hanya jika status = 2 dan berbeda dari status sebelumnya
        if ($request->status == 2 && $user->status != 2) {
            $validation = $this->validateUniqueActiveStatus(
                $request->role,
                $request->role === 'Wali Korong' ? $request->id_korong : null,
                $id // Exclude current user from validation
            );

            if (!$validation['valid']) {
                return back()->withErrors(['status' => $validation['message']])->withInput();
            }
        }

        // Periksa password lama jika password baru diisi
        if ($request->filled('password')) {
            if (!Hash::check($request->input('old_password'), $user->password)) {
                return back()->withErrors(['old_password' => 'Password lama tidak cocok.']);
            }
            $user->password = Hash::make($request->input('password'));
        }

        // Update data user
        $user->nama = $request->input('nama');
        $user->email = $request->input('email');
        $user->role = $request->input('role');
        $user->telepon = $request->input('telepon');
        $user->alamat = $request->input('alamat');
        $user->status = $request->input('status');
        $user->id_korong = $request->role === 'Wali Korong' ? $request->input('id_korong') : null;

        // Update Foto jika ada
        if ($request->hasFile('ttd')) {
            // Hapus Foto lama jika ada
            if ($user->ttd && Storage::exists('images/users/' . $user->ttd)) {
                Storage::delete('images/users/' . $user->ttd);
            }

            // Simpan Foto baru
            $ttdPath = $request->file('ttd')->store('images/users');
            $user->ttd = basename($ttdPath);
        }

        $user->save();

        return back()->with('success', 'Data Pengguna Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $users = User::findOrFail($id);

        // Delete the image file from storage
        if ($users->ttd) {
            Storage::delete('images/users/' . $users->ttd);
        }

        // Delete the record from the database
        $users->delete();

        return redirect()->route('profile-index')->with('success', 'Data Pengguna berhasil dihapus!');
    }
}