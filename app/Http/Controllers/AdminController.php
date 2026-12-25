<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;s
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
            return redirect('/admin/login');
        }

        $coupleName = trim($request->groom_name) . ' & ' . trim($request->bride_name);
        $slug = Str::slug($request->groom_name . '-' . $request->bride_name) . '-' . rand(100, 999);

        DB::table('invitations')->insert([
            'slug' => $slug,
            'couple_name' => $coupleName,
            'customer_whatsapp' => $request->customer_whatsapp,
            'password_encrypted' => Crypt::encryptString($request->password),
            'design_template' => $request->design_template,
            'expires_at' => Carbon::parse($request->expires_at),
            'groom_full_name' => $request->groom_name,
            'bride_full_name' => $request->bride_name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/dashboard')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $coupleName = trim($request->groom_name) . ' & ' . trim($request->bride_name);
        $data = [
            'couple_name' => $coupleName,
            'customer_whatsapp' => $request->customer_whatsapp,
            'design_template' => $request->design_template,
            'expires_at' => Carbon::parse($request->expires_at),
            'groom_full_name' => $request->groom_name,
            'bride_full_name' => $request->bride_name,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password_encrypted'] = Crypt::encryptString($request->password);
        }

        DB::table('invitations')->where('id', $id)->update($data);

        return redirect('/admin/dashboard')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function requestOtp(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $adminWa = env('ADMIN_WHATSAPP');

        if (!$adminWa) {
            return response()->json(['status' => 'error', 'message' => 'ADMIN_WHATSAPP belum diatur di .env / Vercel'], 500);
        }

        DB::table('otps')->insert([
            'code' => $code,
            'action_type' => $request->action_type,
            'target_id' => $request->target_id,
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $msg = "Kode OTP Verifikasi Admin Undangan Digital Anda adalah: *{$code}*\nBerlaku selama 5 menit. Jangan bagikan kode ini kepada siapapun.";
        FonnteService::sendMessage($adminWa, $msg);

        return response()->json(['status' => 'otp_sent', 'message' => 'Kode OTP telah dikirim ke WhatsApp Admin.']);
    }

    public function verifyOtp(Request $request)
    {
        if (!session('admin_logged_in')) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $otp = DB::table('otps')
            ->where('code', $request->code)
            ->where('action_type', $request->action_type)
            ->where('target_id', $request->target_id)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['status' => 'error', 'message' => 'Kode OTP tidak valid atau kadaluarsa.'], 400);
        }

        DB::table('otps')->where('id', $otp->id)->delete();

        $invitation = DB::table('invitations')->where('id', $request->target_id)->first();
        if (!$invitation) {
            return response()->json(['status' => 'error', 'message' => 'Data pelanggan tidak ditemukan.'], 404);
        }

        if ($request->action_type === 'reveal_password') {
            return response()->json([
                'status' => 'success',
                'password' => Crypt::decryptString($invitation->password_encrypted)
            ]);
        }

        if ($request->action_type === 'delete_customer') {
            DB::table('invitations')->where('id', $request->target_id)->delete();
            return response()->json(['status' => 'success', 'message' => 'Data pelanggan berhasil dihapus.']);
        }

        if ($request->action_type === 'edit_customer') {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $invitation->id,
                    'groom_name' => $invitation->groom_full_name,
                    'bride_name' => $invitation->bride_full_name,
                    'customer_whatsapp' => $invitation->customer_whatsapp,
                    'design_template' => $invitation->design_template,
                    'expires_at' => Carbon::parse($invitation->expires_at)->format('Y-m-d'),
                    'password' => Crypt::decryptString($invitation->password_encrypted),
                ]
            ]);
        }
    }

    public function sendLoginLink($id)
    {
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $inv = DB::table('invitations')->where('id', $id)->first();
        if (!$inv || empty($inv->customer_whatsapp)) {
            return back()->with('error', 'Nomor WhatsApp pelanggan belum diisi!');
        }

        $link = url('/u/' . $inv->slug);
        $pass = Crypt::decryptString($inv->password_encrypted);

        // Kirim langsung via Fonnte API (tidak terpotong karakter '&')
        $waMessage = "Halo *{$inv->couple_name}*,\n\nAkun undangan digital Anda sudah aktif!\n\nLink Login: {$link}\nPassword: {$pass}\n\nTerima kasih telah menggunakan layanan kami.";

        FonnteService::sendMessage($inv->customer_whatsapp, $waMessage);

        return back()->with('success', "Link login berhasil dikirim ke WhatsApp {$inv->couple_name} ({$inv->customer_whatsapp})!");
    }
}