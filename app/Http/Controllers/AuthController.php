<?php  
namespace App\Http\Controllers;  
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;  
class AuthController extends Controller {     
    public function showLogin()     
    {         
        return view('auth.login');     
        }      
        public function login(Request $request)     
        {         
            $request->validate([             
                'username' => 'required|string',             
                'password' => 'required|string',         
                ]);          
                $credentials = [             
                    'username' => $request->username,             
                    'password' => $request->password,         
                    ];          
                    if (Auth::attempt($credentials)) {             
                        $request->session()->regenerate();             
                        if (Auth::user()->role === 'admin') {                 
                            return redirect('/admin/usuarios');             
                            }             
                            return redirect('/perfil');         
                            }          
                            return back()->withErrors([             
                                'username' => 'Usuario o contraseña incorrectos.',         
                                ]);     
                                }      
                                public function logout(Request $request)    
                                {         
                                    Auth::logout();        
                                    $request->session()->invalidate();         
                                    $request->session()->regenerateToken();         
                                    return redirect('/login');     
                                    } 
                                    }