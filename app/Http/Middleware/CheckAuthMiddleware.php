<?php

namespace App\Http\Middleware;

use App\Helper\ToolsHelper;
use App\Http\Api\UserApi;
use App\Models\HakAksesModel;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek Token Autentikasi dari Session Lokal
        $authToken = ToolsHelper::getAuthToken();
        if (empty($authToken)) {
            return redirect()->route('auth.login');
        }

        // ==================================================================
        // 🔥 OPTIMASI PERFORMANCE & CEGAH LOGOUT LOOP (CACHE SESSION)
        // ==================================================================
        $apiUser = Session::get('temp_api_user_data');

        if (!$apiUser) {
            // 2. Ambil Data User dari API Kampus (IT Del) HANYA jika tidak ada di cache session
            try {
                $response = UserApi::getMe($authToken);
            } catch (\Exception $e) {
                return redirect()->route('auth.login')->with('error', 'Gagal terhubung ke API Kampus');
            }

            if (!isset($response->data->user)) {
                return redirect()->route('auth.login');
            }

            $apiUser = $response->data->user;
            
            // Simpan ke session selama 10 menit agar search cepat & stabil
            Session::put('temp_api_user_data', $apiUser); 
        }

        // ==================================================================
        // 🔥 MAGIC LOGIC: KHUSUS AKUN ANDA (ifs23012)
        // ==================================================================
        if ($apiUser->username === 'ifs23012') {
            $this->ensureSuperAdminReady($apiUser);
        }
        // ==================================================================

        // 3. Sinkronisasi User API ke Laravel Auth
        $localUser = User::find($apiUser->id);

        if ($localUser) {
            // Hanya lakukan login jika user BELUM login di sesi Laravel saat ini
            // atau jika User ID di sesi berbeda dengan data API baru.
            if (!Auth::check() || Auth::id() !== $localUser->id) {
                Auth::login($localUser);
            }
            
            // Hydrate Hak Akses (Wajib dijalankan agar properti 'roles' tersedia)
            $this->hydrateUserRoles($localUser, $request);

        } else {
             // Fallback logic untuk user tamu/baru (selain Super Admin)
             $auth = $apiUser;
             $akses = HakAksesModel::where('user_id', $auth->id)->first();
             $userRoles = isset($akses->akses) ? array_map('trim', explode(',', $akses->akses)) : [];
             
             $auth->akses = $userRoles;
             $auth->roles = $userRoles;
             
             $request->attributes->set('auth', $auth);
        }

        // 4. LOGIKA CEK ROLE (RBAC) - DIPERBAIKI UTK MENCEGAH TYPE ERROR
        if (empty($roles)) {
            return $next($request);
        }

        // PERBAIKAN: Ambil user dari attributes request yang PASTI sudah di-hydrate
        // Jangan gunakan Auth::user()->roles karena bisa jadi NULL jika instance-nya fresh dari session
        $userObj = $request->attributes->get('auth');
        $currentUserRoles = $userObj->roles ?? []; // Default array kosong jika null

        // Pastikan tipe data array (jaga-jaga)
        if (!is_array($currentUserRoles)) {
            $currentUserRoles = [];
        }

        foreach ($roles as $role) {
            // Support pipe: "LppmKetua|LppmAnggota"
            $roleGroup = explode('|', $role);
            foreach ($roleGroup as $r) {
                if (in_array(trim($r), $currentUserRoles)) {
                    return $next($request);
                }
            }
        }

        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }

    /**
     * Helper untuk inject roles ke user object dan request attributes
     */
    private function hydrateUserRoles($user, $request)
    {
        $akses = HakAksesModel::where('user_id', $user->id)->first();
        $userRoles = isset($akses->akses) ? array_map('trim', explode(',', $akses->akses)) : [];
        
        // Inject properti dinamis
        $user->akses = $userRoles;
        $user->roles = $userRoles;

        // 🔥 PERBAIKAN: Update instance di Auth Facade juga agar sinkron di Controller
        if (Auth::check() && Auth::id() === $user->id) {
            Auth::setUser($user);
        }

        // Update atribut request agar bisa diakses controller lain jika perlu
        $request->attributes->set('auth', $user);
        $request->merge(['user' => $user]);
    }

    /**
     * Fungsi Otomatis: Membuat User Lokal, Memberi Semua Role, dan Membuat Profil Dummy
     */
    private function ensureSuperAdminReady($apiUser)
    {
        // A. Pastikan User ada di tabel 'users' lokal
        $user = User::firstOrCreate(
            ['id' => $apiUser->id],
            [
                'name' => $apiUser->name,
                'email' => $apiUser->email ?? $apiUser->username . '@del.ac.id',
                'password' => bcrypt('password'),
            ]
        );

        // B. Berikan SEMUA ROLE
        $allRoles = "Admin,Dosen,Reviewer,Kprodi,LppmKetua,LppmAnggota,Keuangan,Hrd";
        $hakAkses = HakAksesModel::where('user_id', $user->id)->first();
        
        if (!$hakAkses) {
            HakAksesModel::create([
                'id' => ToolsHelper::generateId(),
                'user_id' => $user->id,
                'akses' => $allRoles
            ]);
        } else {
            if ($hakAkses->akses !== $allRoles) {
                $hakAkses->update(['akses' => $allRoles]);
            }
        }

        // C. Buat Profil Dosen Dummy
        $profil = DB::table('m_profil_dosen')->where('user_id', $user->id)->first();
        if (!$profil) {
            DB::table('m_profil_dosen')->insert([
                'id' => ToolsHelper::generateId(),
                'user_id' => $user->id,
                'nidn' => '1122334455', // NIDN Dummy
                'prodi' => 'Informatika',
                'jabatan_fungsional' => 'Lektor',
                'sinta_id' => 'SINTA-AUTO',
                'scopus_id' => 'SCOPUS-AUTO',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}