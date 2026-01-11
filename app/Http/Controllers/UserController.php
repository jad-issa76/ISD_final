<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /* =======================
       ADMIN CHECK (STEP 3)
    ======================== */
    private function ensureAdmin()
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@medguide.com') {
            abort(403, 'Admins only');
        }
    }

    /* =======================
       AUTH
    ======================== */

    // Registration
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Registration successful! You can now log in.');
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->email === 'admin@medguide.com') {
    return redirect()->route('admin');
}
return redirect('/user');
    
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /* =======================
       USER SEARCH
    ======================== */

    public function search(Request $request)
    {
        $q = trim($request->query('q', ''));

        if ($q === '') {
            return view('user', ['results' => collect(), 'q' => $q]);
        }

        $results = DB::table('medicine_pharmacy as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('pharmacies as p', 'p.id', '=', 'mp.pharmacy_id')
            ->where('m.name', 'like', "%{$q}%")
            ->select(
                'm.name as medicine',
                'p.name as pharmacy',
                'mp.price as price'
            )
            ->orderBy('mp.price', 'asc')
            ->get();

        return view('user', ['results' => $results, 'q' => $q]);
    }

    /* =======================
       PHARMACIES (ADMIN)
    ======================== */

    public function pharmaciesIndex()
{
    $this->ensureAdmin();

    $pharmacies = DB::table('pharmacies')
        ->orderBy('name')
        ->get();

    // ✅ Make sure it loads the correct view file: resources/views/Pharmacies.blade.php
    return view('Pharmacies', compact('pharmacies'));
}


    public function pharmacyCreate()
    {
        $this->ensureAdmin();

        return view('Pharmacyadd');
    }

    public function pharmacyStore(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255|unique:pharmacies,name',
        ]);

        DB::table('pharmacies')->insert([
            'name'       => $request->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pharmacies.index')->with('success', 'Pharmacy added successfully!');

    }

    /* =======================
       MEDICINES (ADMIN)
    ======================== */

    public function medicinesIndex()
    {
        $this->ensureAdmin();

        $medicines = DB::table('medicine_pharmacy as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->select(
                'm.name as name',
                DB::raw('MIN(mp.price) as price')
            )
            ->groupBy('m.name')
            ->orderBy('m.name')
            ->get();

        return view('medicines', compact('medicines'));
    }

    public function medicineCreate()
    {
        $this->ensureAdmin();

        $pharmacies = DB::table('pharmacies')->orderBy('name')->get();
        return view('medicinesadd', compact('pharmacies'));
    }

    public function medicineStore(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name'        => 'required|string|max:255',
            'pharmacy_id' => 'required|exists:pharmacies,id',
            'price'       => 'required|numeric|min:0',
        ]);

        // Create or get medicine (case-insensitive)
        $existing = DB::table('medicines')
            ->whereRaw('LOWER(name) = ?', [strtolower($request->name)])
            ->first();

        if ($existing) {
            $medicineId = $existing->id;
        } else {
            $medicineId = DB::table('medicines')->insertGetId([
                'name'       => $request->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Insert or update pivot
        $pivot = DB::table('medicine_pharmacy')
            ->where('medicine_id', $medicineId)
            ->where('pharmacy_id', $request->pharmacy_id)
            ->first();

        if ($pivot) {
            DB::table('medicine_pharmacy')
                ->where('medicine_id', $medicineId)
                ->where('pharmacy_id', $request->pharmacy_id)
                ->update([
                    'price'      => $request->price,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('medicine_pharmacy')->insert([
                'medicine_id' => $medicineId,
                'pharmacy_id' => $request->pharmacy_id,
                'price'       => $request->price,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return redirect('/medicines')->with('success', 'Medicine saved successfully!');
    }
}
