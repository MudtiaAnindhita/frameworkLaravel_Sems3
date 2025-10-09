<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        $data['username'] = 'Mudtia Anindhita';
        $data['last_login'] = date('Y-m-d H:i:s');
        $data['list_pendidikan'] = ['SD', 'SMP', 'SMA', 'S1', 'S2', 'S3'];

        return view('login-form',$data);
    }
    public function login(Request $request)
    {
        if (!isset($request->username) || !isset($request->password)) {
            return back()->with('error', 'Username dan Password harus diisi!');
        }
        $username = $request->username;
        $password = $request->password;

        $panjang = 0;
        foreach (str_split($password) as $huruf) {
            $panjang++;
        }
        // password kurang dari 3 karakter
        if ($panjang < 3) {
            return back()->with('error', 'Password harus minimal 3 karakter!');
        }
        // password huruf  kapital
        $adaKapital = false;
        for ($i = 0; $i < $panjang; $i++) {
            $huruf = $password[$i];
            if ($huruf >= 'A' && $huruf <= 'Z') {
                $adaKapital = true;
            }
        }
        if ($adaKapital == false) {
            return back()->with('error', 'Password harus mengandung huruf kapital!');
        }
        if ($username == $password) {
            return back()->with('success', 'Login berhasil!');
        } else {
            return back()->with('error', 'Username atau password salah!');
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}