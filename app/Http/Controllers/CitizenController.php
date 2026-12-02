<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CitizenController extends Controller
{
    // ─── HOME PAGE ───────────────────────────────────────────────────────────

    public function index()
    {
        $areas      = DB::table('areas')->get();
        $categories = DB::table('categories')->get();
        $councils   = DB::table('municipal_councils')->get();

        $citizen    = null;
        $complaints = collect();
        $schedules  = collect();

        if (session('citizen_id')) {
            $citizen = DB::table('citizens')->where('c_id', session('citizen_id'))->first();

            $complaints = DB::table('complaints')
                ->where('c_id', session('citizen_id'))
                ->orderBy('co_id', 'desc')
                ->get();

            // Schedules for citizen's area
            if ($citizen && $citizen->a_id) {
                $schedules = DB::table('schedules')
                    ->where('a_id', $citizen->a_id)
                    ->orderBy('she_date', 'desc')
                    ->get();
            }
        }

        return view('citizen.home', compact(
            'areas', 'categories', 'councils',
            'citizen', 'complaints', 'schedules'
        ));
    }

    // ─── REGISTER ────────────────────────────────────────────────────────────

    public function register(Request $request)
    {
        $request->validate([
            'c_name'    => 'required',
            'c_email'   => 'required|email|unique:citizens,c_email',
            'c_passward'=> 'required|min:6',
            'c_nic'     => 'required',
            'c_tele'    => 'required',
            'c_address' => 'required',
            'a_id'      => 'required',
        ]);

        $id = DB::table('citizens')->insertGetId([
            'c_name'     => $request->c_name,
            'c_email'    => $request->c_email,
            'c_passward' => Hash::make($request->c_passward),
            'c_nic'      => $request->c_nic,
            'c_tele'     => $request->c_tele,
            'c_address'  => $request->c_address,
            'a_id'       => $request->a_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session([
            'citizen_id'    => $id,
            'citizen_name'  => $request->c_name,
            'citizen_email' => $request->c_email,
        ]);

        return redirect()->route('citizen.home')->with('success', 'Registration successful! Welcome, ' . $request->c_name . '!');
    }

    // ─── LOGIN ───────────────────────────────────────────────────────────────

    public function login(Request $request)
    {
        $request->validate([
            'c_email'    => 'required|email',
            'c_passward' => 'required',
        ]);

        $citizen = DB::table('citizens')->where('c_email', $request->c_email)->first();

        if (!$citizen) {
            return back()->withErrors(['c_email' => 'No account found with this email.'])->withInput();
        }

        $ok = Hash::check($request->c_passward, $citizen->c_passward)
           || $request->c_passward === $citizen->c_passward;

        if (!$ok) {
            return back()->withErrors(['c_passward' => 'Incorrect password.'])->withInput();
        }

        session([
            'citizen_id'    => $citizen->c_id,
            'citizen_name'  => $citizen->c_name,
            'citizen_email' => $citizen->c_email,
        ]);

        return redirect()->route('citizen.home')->with('success', 'Welcome back, ' . $citizen->c_name . '!');
    }

    // ─── LOGOUT ──────────────────────────────────────────────────────────────

    public function logout()
    {
        session()->forget(['citizen_id', 'citizen_name', 'citizen_email']);
        return redirect()->route('citizen.home')->with('success', 'Logged out.');
    }

    // ─── SUBMIT COMPLAINT ────────────────────────────────────────────────────

    public function storeComplaint(Request $request)
    {
        if (!session('citizen_id')) {
            return redirect()->route('citizen.home')->with('error', 'Please log in first.');
        }

        $request->validate([
            'cat_id'         => 'required',
            'co_description' => 'required',
            'co_latitude'    => 'required|numeric',
            'co_longitude'   => 'required|numeric',
            'a_id'           => 'required',
        ]);

        $imagePath = null;
        if ($request->hasFile('co_image')) {
            $file      = $request->file('co_image');
            $filename  = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $imagePath = 'uploads/' . $filename;
        }

        DB::table('complaints')->insert([
            'c_id'           => session('citizen_id'),
            'cat_id'         => $request->cat_id,
            'co_description' => $request->co_description,
            'co_latitude'    => $request->co_latitude,
            'co_longitude'   => $request->co_longitude,
            'status'         => 'Pending',
            'co_image'       => $imagePath,
            'a_id'           => $request->a_id,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('citizen.home')->with('success', 'Complaint submitted successfully!');
    }

    // ─── UPDATE ACCOUNT ──────────────────────────────────────────────────────

    public function updateAccount(Request $request)
    {
        if (!session('citizen_id')) {
            return redirect()->route('citizen.home');
        }

        $request->validate([
            'c_name'  => 'required',
            'c_email' => 'required|email',
            'c_tele'  => 'required',
        ]);

        $data = [
            'c_name'     => $request->c_name,
            'c_email'    => $request->c_email,
            'c_tele'     => $request->c_tele,
            'c_address'  => $request->c_address ?? '',
            'updated_at' => now(),
        ];

        if ($request->filled('c_passward')) {
            $data['c_passward'] = Hash::make($request->c_passward);
        }

        DB::table('citizens')->where('c_id', session('citizen_id'))->update($data);
        session(['citizen_name' => $request->c_name, 'citizen_email' => $request->c_email]);

        return redirect()->route('citizen.home')->with('success', 'Account updated!');
    }
}
