<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Area;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Schedule;
use App\Models\Citizen;

class CitizenController extends Controller
{
    // Citizen home page
    public function index()
    {
        $areas      = Area::all();
        $categories = Category::all();
        $schedules  = Schedule::with(['vehicle', 'areas'])->orderBy('Date', 'desc')->get();
        $complaints = Complaint::with(['area', 'category'])->get();
        $citizens   = Citizen::all();

        return view('citizen.home', compact('areas', 'categories', 'schedules', 'complaints', 'citizens'));
    }

    // Citizen register
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:citizens,Email',
            'password' => 'required|min:6',
            'aid'      => 'required',
        ]);

        $cid  = 'C-' . str_pad(Citizen::count() + 1, 3, '0', STR_PAD_LEFT);
        $area = Area::find($request->aid);

        Citizen::create([
            'CID'      => $cid,
            'Name'     => $request->name,
            'Email'    => $request->email,
            'Password' => Hash::make($request->password),
            'NIC'      => $request->nic ?: 'NIC-' . $cid,
            'Tele'     => $request->tele ?? '',
            'AID'      => $request->aid,
            'MID'      => $area->MID ?? '',
        ]);

        session([
            'citizen_id'   => $cid,
            'citizen_name' => $request->name,
            'citizen_aid'  => $request->aid,
        ]);

        return redirect()->route('citizen.home')->with('success', 'Welcome, ' . $request->name . '!');
    }

    // Citizen login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $citizen = Citizen::where('Email', $request->email)->first();

        if (!$citizen) {
            return back()->withErrors(['email' => 'No account found with this email.'])->withInput();
        }

        $passwordOk = Hash::check($request->password, $citizen->Password)
                   || $request->password === $citizen->Password;

        if (!$passwordOk) {
            return back()->withErrors(['password' => 'Incorrect password.'])->withInput();
        }

        session([
            'citizen_id'   => $citizen->CID,
            'citizen_name' => $citizen->Name,
            'citizen_aid'  => $citizen->AID,
        ]);

        return redirect()->route('citizen.home')->with('success', 'Welcome back, ' . $citizen->Name . '!');
    }

    // Citizen logout
    public function logout()
    {
        session()->forget(['citizen_id', 'citizen_name', 'citizen_aid']);
        return redirect()->route('citizen.home')->with('success', 'You have been logged out.');
    }

    // Submit complaint
    public function storeComplaint(Request $request)
    {
        if (!session('citizen_id')) {
            return back()->with('error', 'Please log in to submit a complaint.');
        }

        $request->validate([
            'cat_id'      => 'required',
            'aid'         => 'required',
            'description' => 'required',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $file      = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
        }

        $coid = 'CO-' . str_pad(Complaint::count() + 1, 3, '0', STR_PAD_LEFT);

        Complaint::create([
            'COID'        => $coid,
            'Description' => $request->description,
            'Status'      => 'Pending',
            'Image'       => $imageName,
            'Latitude'    => $request->latitude ?? 6.0535,
            'Longitude'   => $request->longitude ?? 80.2210,
            'CID'         => session('citizen_id'),
            'AID'         => $request->aid,
            'CatID'       => $request->cat_id,
        ]);

        return back()->with('success', 'Complaint submitted successfully!');
    }

    // Update citizen account
    public function updateAccount(Request $request)
    {
        if (!session('citizen_id')) {
            return redirect()->route('citizen.home');
        }

        $citizen = Citizen::find(session('citizen_id'));

        $citizen->update([
            'Name' => $request->name ?? $citizen->Name,
            'Tele' => $request->tele ?? $citizen->Tele,
            'AID'  => $request->aid  ?? $citizen->AID,
        ]);

        if ($request->filled('password')) {
            $citizen->update(['Password' => Hash::make($request->password)]);
        }

        session([
            'citizen_name' => $citizen->Name,
            'citizen_aid'  => $citizen->AID,
        ]);

        return back()->with('success', 'Account updated successfully!');
    }
}