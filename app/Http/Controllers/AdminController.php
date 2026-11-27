<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Get basic details from database
        $council = DB::table('municipal_councils')->first();
        $admin = DB::table('admins')->first();
        $vehicles = DB::table('vehicles')->get();
        $complaints = DB::table('complaints')->get();
        $schedules = DB::table('schedules')->get();
        $route = DB::table('routes')->first();

        // 2. Send all data to the View
        return view('admin.dashboard', compact(
            'council',
            'admin',
            'vehicles',
            'complaints',
            'schedules',
            'route'
        ));
    }

            // Save New Waste Collection Schedule
    public function storeSchedule(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'a_id' => 'required',
            'v_id' => 'required',
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // Save directly into schedules table using she_date
        \Illuminate\Support\Facades\DB::table('schedules')->insert([
            'a_id' => $request->a_id,
            'v_id' => $request->v_id,
            'she_date' => $request->date, 
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'Scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'New Schedule created successfully!');
    }

           

        //update compaint status to resolved

        public function resolveComplaint($id)
        {
            //update ststus column

            \Illuminate\Support\Facades\DB::table('complaints')
            ->where('co_id',$id)
            ->update([
                'status'=>'Resolved',
                'updated_at'=>now(),
            ]);

            //redirect back to dshboard after success

            return redirect()->route('admin.dashboard')->with('success','Complaint marked as Resolved Successfully');
        }
}