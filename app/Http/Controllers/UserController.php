<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{


    public function index(SearchRequest $request)
{
    $keyword = $request->input('search');

    if($keyword) {
        $users = User::whereRaw("MATCH(name, email) AGAINST(? IN BOOLEAN MODE)", [$keyword])
            ->paginate(10)
            ->withQueryString();
    } else {
        $users = User::query()->paginate(10)->withQueryString();
    }

    return view('users.index', compact('users'));
}

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(StoreRequest $request)
    {
        $dataReq = $request->validated();

        $data['name'] = $dataReq['name'];
        $data['email'] = $dataReq['email'];
        $data['password'] = Hash::make($dataReq['password']);
        $data['role_id'] = $dataReq['role_id'];

        User::create($data);

        return redirect()->route('admin.users')->with('success', 'User berhasil dibuat');
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {

        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateRequest $request, User $user)
    {
        $dataReq = $request->validated(); // validasi data pada form input

        $user->name    = $dataReq['name'];    // hasil lolos validasi dari attribute name pada input form
        $user->email   = $dataReq['email'];
        $user->role_id = $dataReq['role_id']; // nama kolom pada tabel user pada model

        if (!empty($dataReq['password'])) {
            $user->password = Hash::make($dataReq['password']); // jika input password di isi maka password diubah jika di kosongkan maka password tidak diubah
        }

        $user->save(); // proses simpan ke database pada tabel users

        return redirect()->route('admin.users')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}
