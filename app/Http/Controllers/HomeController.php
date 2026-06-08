<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:Tab-MainDashboard');
        // Fir check karega ki user ke paas sidebar wale "Dashboard" ki permission hai ya nahi
      

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        
        // Agar user ke paas dashboard permission nahi hai, toh pehli permitted index page par bhej dein
        if (!auth()->user()->can('Dashboard')) {
            return app(\App\Http\Controllers\LoginController::class)->permissionRedirect(auth()->user(), 'main');
        }
        return view('index');
    }

    public function get_city_list(Request $request)
    {
        $state_id = $request->state_id;
        $where = [
            'state' => $state_id

        ];
        $data = CityState::where($where)->get();
        // $data = City::where($where)->get();
        return json_encode($data);
    }
}
