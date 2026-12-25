<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\FonnteService;
use Carbon\Carbon;

class AdminController extends Controller
{
    // --- BAGIAN LOGIN & LOGOUT ADMIN ---
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect('/admin/dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $admin = DB::table('users_admin')->where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_logged_in' => true, 'admin_id' => $admin->id]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_id']);
        return redirect('/admin/login');
    }

    // --- BAGIAN DASHBOARD & KELOLA PELANGGAN ---
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $invitations = DB::table('invitations')->latest()->get();
        return view('admin.dashboard', compact('invitations'));
    }

    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $coupleName = trim($request->groom_name) . ' & ' . trim($request->bride_name);
        $slug = Str::slug($request->groom_name . '-' . $request->bride_name) . '-' . rand(100, 999);

        DB::table('invitations')->insert([
            'slug' => $slug,
            'couple_name' => $coupleName,
            'password_encrypted' => Crypt::encryptString($request->password),
            'design_template' => $request->design_template,
            'expires_at' => Carbon::parse($request->expires_at),
            'groom_full_name' => $request->groom_name,
            'bride_full_name' => $request->bride_name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Pelanggan berhasil ditambahkan!']);
    }

    public function requestOtp(Request $request)
    {
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $adminWa = env('ADMIN_WHATSAPP'); // Nomor WA Admin di .env

        DB::table('otps')->insert([
            'code' => $code,
            'action_type' => $request->action_type,
            'target_id' => $request->target_id,
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $msg = "Kode OTP Verifikasi Admin Undangan Digital Anda adalah: *{$code}*. Berlaku 5 menit.";
        FonnteService::sendMessage($adminWa, $msg);

        return response()->json(['status' => 'otp_sent']);
    }

    public function verifyOtp(Request $request)
    {
        $otp = DB::table('otps')
            ->where('code', $request->code)
            ->where('action_type', $request->action_type)
            ->where('target_id', $request->target_id)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['status' => 'error', 'message' => 'Kode OTP tidak valid atau kadaluarsa'], 400);
        }

        // Hapus OTP setelah dipakai
        DB::table('otps')->where('id', $otp->id)->delete();

        $invitation = DB::table('invitations')->where('id', $request->target_id)->first();

        if ($request->action_type === 'reveal_password') {
            return response()->json([
                'status' => 'success',
                'password' => Crypt::decryptString($invitation->password_encrypted)
            ]);
        }

        if ($request->action_type === 'delete_customer') {
            DB::table('invitations')->where('id', $request->target_id)->delete();
            return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        }

        if ($request->action_type === 'edit_customer') {
            return response()->json(['status' => 'success', 'data' => $invitation]);
        }
    }

    public function sendLoginLink($id)
    {
        $inv = DB::table('invitations')->where('id', $id)->first();
        $link = url('/u/' . $inv->slug);
        $pass = Crypt::decryptString($inv->password_encrypted);

        $waMessage = "Halo *{$inv->couple_name}*,%0A%0AAkun undangan digital Anda sudah aktif!%0ALink Login: {$link}%0APassword: {$pass}";
        return redirect("https://wa.me/?text={$waMessage}");
    }
}