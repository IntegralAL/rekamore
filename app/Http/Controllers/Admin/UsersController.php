<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\Auth;
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b

class UsersController extends Controller
{
    public function index(Request $request) {
<<<<<<< HEAD
=======
        $title = 'Админка - Пользователи системы';
        $id_admin = Auth::user()->id;
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
        if ($request->ajax()) {
            $user = User::find($request->id);
            $request->offsetUnset('id');
            $user->update($request->all());
        }

        $users = User::query()->paginate(15);

        if ($request->ajax()) {
<<<<<<< HEAD
           return view('admin.users.index_ajax', compact('users'));
        } else {
            return view('admin.users.index', compact('users'));
        }
    }

=======
           return view('admin.users.index_ajax', compact('users', 'id_admin'));
        } else {
            return view('admin.users.index', compact('users', 'title', 'id_admin'));
        }
    }

    public function roles(Request $request) {
        if ($request->ajax()) {
            $user = User::find($request->id);
            $request->offsetUnset('id');
            $user->update($request->all());
        }

        $users = User::query()->paginate(15);

        if ($request->ajax()) {
            return view('admin.users.roles.index_ajax', compact('users'));
        } else {
            return view('admin.users.roles.index', compact('users'));
        }
    }
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
