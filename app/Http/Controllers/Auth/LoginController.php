<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $inputVal = $request->all();

        $this->validate($request, [
            'phone_number' => 'required',
            'password' => 'required|min:8',
        ]);

        $td = Carbon::now();
        $tanggal_sekarang = $td->toDateString();





        if (auth()->attempt(array('phone_number' => $inputVal['phone_number'], 'password' => $inputVal['password']))) {

            if (auth()->user()->block >= 3) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'User Terblokir!.');
            } elseif (auth()->user()->is_admin == 1 and auth()->user()->block <= 2) {
                User::where('phone_number', $inputVal['phone_number'])->update([
                    'block' => 0,
                ]);

                if ($inputVal['password'] == "P@ssw0rd") {
                    return redirect()->route('changePasswordExp');
                }
                Alert::toast('Login Berhasil', 'success')->width('25rem')->padding('5px');
                return redirect()->route('admin');
            } elseif (auth()->user()->is_admin == 0 and auth()->user()->block <= 2) {
                User::where('phone_number', $inputVal['phone_number'])->update([
                    'block' => 0,
                ]);
                if ($inputVal['password'] == "P@ssw0rd") {
                    return redirect()->route('changePasswordExp');
                }

                Alert::toast('Login Berhasil', 'success')->width('25rem')->padding('5px');
                return redirect()->route('home');
            }
        } else {
            $cek_block = User::where([
                ['phone_number', '=', $inputVal['phone_number']]
            ])->first();
            $awal_block = $cek_block['block'];

            if ($awal_block >= 3) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'User Terblokir!.');
            }

            User::where('phone_number', $inputVal['phone_number'])
                ->update(['block' => $awal_block + 1]);
            return redirect()->route('login')
                ->with('error', 'User & Password Salah!.');
        }
    }
}
