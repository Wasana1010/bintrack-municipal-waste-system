<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ─── AUTH ────────────────────────────────────────────────────────────────

    public function showLoginForm()
    {
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $admin = DB::table('admins')->where('u_email', $request->email)->first();

        if (!$admin) {
            return back()->withErrors(['email' => 'No account found with this email.'])->withInput();
        }

        $ok = Hash::check($request->password, $admin->u_password)
           || $request->password === $admin->u_password;

        if (!$ok) {
            return back()->withErrors(['password' => 'Incorrect password.'])->withInput();
        }

        $council = DB::table('municipal_councils')->where('m_id', $admin->m_id)->first();

        session([
            'admin_id'           => $admin->u_id,
            'admin_name'         => $admin->u_name,
            'admin_email'        => $admin->u_email,
            'admin_m_id'         => $admin->m_id,
            'admin_council_name' => $council->council_name ?? 'Municipal Council',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome, ' . $admin->u_name . '!');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_name', 'admin_email', 'admin_m_id', 'admin_council_name']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // ─── DASHBOARD ───────────────────────────────────────────────────────────

    public function dashboard()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login')->with('error', 'Please log in first.');
        }

        $mId        = session('admin_m_id', 1);
        $admin      = DB::table('admins')->where('u_id', session('admin_id'))->first();
        $areas      = DB::table('areas')->where('m_id', $mId)->get();
        $areaIds    = $areas->pluck('a_id');

        $complaints    = DB::table('complaints')->whereIn('a_id', $areaIds)->orderByDesc('co_id')->get();
        $schedules     = DB::table('schedules')->whereIn('a_id', $areaIds)->orderByDesc('she_id')->get();
        $vehicles      = DB::table('vehicles')->get();
        $routes        = DB::table('routes')->get();
        $vehicleRoutes = DB::table('vehicle_route')->get();
        $categories    = DB::table('categories')->get();
        $councils      = DB::table('municipal_councils')->get();
        $boundary      = cache()->get('boundary_' . $mId, []);

        $stats = [
            'total_complaints'   => $complaints->count(),
            'pending_complaints' => $complaints->where('status', 'Pending')->count(),
            'total_vehicles'     => $vehicles->count(),
            'total_areas'        => $areas->count(),
            'total_schedules'    => $schedules->count(),
        ];

        return view('admin.dashboard', compact(
            'admin', 'complaints', 'vehicles', 'routes', 'vehicleRoutes', 'schedules',
            'areas', 'categories', 'councils', 'stats', 'boundary'
        ));
    }

    // ─── MY ACCOUNT ──────────────────────────────────────────────────────────

    public function updateAccount(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
        ]);

        $data = [
            'u_name'  => $request->name,
            'u_email' => $request->email,
            'u_tele'  => $request->tele ?? '',
        ];

        if ($request->filled('password')) {
            $data['u_password'] = Hash::make($request->password);
        }

        DB::table('admins')->where('u_id', session('admin_id'))->update($data);
        session(['admin_name' => $request->name, 'admin_email' => $request->email]);

        return back()->with('success', 'Account updated successfully!');
    }

    public function storeAdmin(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:admins,u_email',
            'password' => 'required|min:6',
            'mid'      => 'required',
        ]);

        DB::table('admins')->insert([
            'u_name'     => $request->name,
            'u_email'    => $request->email,
            'u_password' => Hash::make($request->password),
            'u_nic'      => $request->nic ?: ('NIC-' . time()),
            'u_tele'     => $request->tele ?? '',
            'm_id'       => $request->mid,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'New admin added!');
    }

    // ─── COMPLAINTS ──────────────────────────────────────────────────────────

    public function updateComplaint(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('complaints')->where('co_id', $id)->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Complaint status updated.');
    }

    // ─── VEHICLES ────────────────────────────────────────────────────────────

    public function storeVehicle(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'v_number' => 'required',
            'v_type'   => 'required',
            'v_model'  => 'required',
        ]);

        DB::table('vehicles')->insert([
            'v_number'   => $request->v_number,
            'v_type'     => $request->v_type,
            'v_model'    => $request->v_model,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Vehicle added!');
    }

    public function deleteVehicle($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('vehicles')->where('v_id', $id)->delete();
        return back()->with('success', 'Vehicle deleted.');
    }

    public function updateVehicle(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'v_number' => 'required',
            'v_type'   => 'required',
            'v_model'  => 'required',
        ]);

        DB::table('vehicles')->where('v_id', $id)->update([
            'v_number'   => $request->v_number,
            'v_type'     => $request->v_type,
            'v_model'    => $request->v_model,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Vehicle updated!');
    }

    // ─── VEHICLE ROUTES ──────────────────────────────────────────────────────

    public function storeVehicleRoute(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'v_id' => 'required',
            'r_id' => 'required',
        ]);

        DB::table('vehicle_route')->insert([
            'v_id' => $request->v_id,
            'r_id' => $request->r_id,
        ]);

        return back()->with('success', 'Route assigned to vehicle!');
    }

    public function deleteVehicleRoute($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('vehicle_route')->where('vr_id', $id)->delete();
        return back()->with('success', 'Vehicle route removed!');
    }

    // ─── SCHEDULES ───────────────────────────────────────────────────────────

    public function storeSchedule(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'v_id'       => 'required',
            'a_id'       => 'required',
            'she_date'   => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        DB::table('schedules')->insert([
            'v_id'       => $request->v_id,
            'a_id'       => $request->a_id,
            'she_date'   => $request->she_date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'Status'     => 'Scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Schedule added!');
    }

    public function updateSchedule(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('schedules')->where('she_id', $id)->update([
            'v_id'       => $request->v_id,
            'a_id'       => $request->a_id,
            'she_date'   => $request->she_date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'Status'     => $request->status ?? 'Scheduled',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Schedule updated.');
    }

    public function deleteSchedule($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('schedules')->where('she_id', $id)->delete();
        return back()->with('success', 'Schedule deleted.');
    }

    // ─── AREAS ───────────────────────────────────────────────────────────────

    public function storeArea(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'area_name' => 'required',
            'm_id'      => 'required',
        ]);

        DB::table('areas')->insert([
            'area_name'  => $request->area_name,
            'm_id'       => $request->m_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Area added!');
    }

    public function deleteArea($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('areas')->where('a_id', $id)->delete();
        return back()->with('success', 'Area deleted.');
    }

    public function updateArea(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'area_name' => 'required',
            'm_id'      => 'required',
        ]);

        DB::table('areas')->where('a_id', $id)->update([
            'area_name'  => $request->area_name,
            'm_id'       => $request->m_id,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Area updated!');
    }

    // ─── CATEGORIES ──────────────────────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate(['cat_name' => 'required']);

        DB::table('categories')->insert([
            'cat_name'   => $request->cat_name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Category added!');
    }

    public function deleteCategory($id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('categories')->where('cat_id', $id)->delete();
        return back()->with('success', 'Category deleted.');
    }

    public function updateCategory(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate(['cat_name' => 'required']);

        DB::table('categories')->where('cat_id', $id)->update([
            'cat_name'   => $request->cat_name,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Category updated!');
    }

    // ─── COUNCILS ────────────────────────────────────────────────────────────

    public function storeCouncil(Request $request)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'council_name' => 'required',
            'council_type' => 'required',
        ]);

        DB::table('municipal_councils')->insert([
            'council_name' => $request->council_name . ' ' . $request->council_type,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return back()->with('success', 'Council added!');
    }

    public function updateCouncil(Request $request, $id)
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate(['council_name' => 'required']);

        DB::table('municipal_councils')->where('m_id', $id)->update([
            'council_name' => $request->council_name,
            'updated_at'   => now(),
        ]);

        return back()->with('success', 'Council updated!');
    }

    // ─── LIVE TRACKING & BOUNDARY ────────────────────────────────────────────

    public function saveTruckLocation(Request $request)
    {
        cache()->put('live_truck', [
            'active' => $request->active,
            'lat'    => $request->lat,
            'lng'    => $request->lng,
        ], 300);
        return response()->json(['ok' => true]);
    }

    public function getTruckLocation()
    {
        return response()->json(cache()->get('live_truck', ['active' => false]));
    }

    public function saveBoundary(Request $request)
    {
        if (!session('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        cache()->forever('boundary_' . session('admin_m_id', 1), $request->points);
        return response()->json(['ok' => true]);
    }
}