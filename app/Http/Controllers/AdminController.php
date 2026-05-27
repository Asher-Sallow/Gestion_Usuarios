<?php  
namespace App\Http\Controllers;  
use App\Models\User; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Hash;  

class AdminController extends Controller {     
    public function index()     
    {         
        $usuarios = User::latest()->get();         
        return view('admin.index', compact('usuarios'));     
        }      
        public function create()     
        {         
            return view('admin.create');     
            }      
            public function store(Request $request)     
            {         
                $request->validate([             
                    'name'     => 'required|string|max:100',             
                    'username' => 'required|string|max:50|unique:users',             
                    'email'    => 'required|email|unique:users',             
                    'password' => 'required|string|min:6',             
                    'role'     => 'required|in:admin,user',         
                    ]);          
                    User::create([             
                        'name'     => $request->name,             
                        'username' => $request->username,             
                        'email'    => $request->email,             
                        'password' => Hash::make($request->password),             
                        'role'     => $request->role,         
                        ]);          
                        return redirect('/admin/usuarios')->with('success', 'Usuario creado correctamente.');     
                        }      
                        public function edit($id)     
                        {         
                            $usuario = User::findOrFail($id);         
                            return view('admin.edit', compact('usuario'));     
                            }      
                            public function update(Request $request, $id)     
                            {         
                                $usuario = User::findOrFail($id);          
                                $request->validate([             
                                    'name'     => 'required|string|max:100',             
                                    'username' => 'required|string|max:50|unique:users,username,'.$id,             
                                    'email'    => 'required|email|unique:users,email,'.$id,             
                                    'role'     => 'required|in:admin,user',         
                                    ]);          
                                    $datos = [             
                                        'name'     => $request->name,             
                                        'username' => $request->username,             
                                        'email'    => $request->email,             
                                        'role'     => $request->role,         
                                        ];          
                                        if ($request->filled('password')) {             
                                            $datos['password'] = Hash::make($request->password);         
                                            }          
                                            $usuario->update($datos);          
                                            return redirect('/admin/usuarios')->with('success', 'Usuario actualizado correctamente.');    
                                            }      
                                            public function destroy($id)     
                                            {         
                                                $usuario = User::findOrFail($id);         
                                                $usuario->delete();         
                                                return redirect('/admin/usuarios')->with('success', 'Usuario eliminado correctamente.');     
                                                } 
                                                }