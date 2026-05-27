<?php  

namespace App\Http\Controllers;  
use Illuminate\Support\Facades\Auth;  
class ProfileController extends Controller {     
    public function index()     
    {         
        $usuario = Auth::user();         
        return view('user.profile', compact('usuario'));     
        } 
        }