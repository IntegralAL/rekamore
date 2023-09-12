<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
<<<<<<< HEAD
=======
use App\Models\Worker;
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
use Illuminate\Http\Request;

class WorkersController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $user = User::find($request->id);
            $request->offsetUnset('id');
            $user->update($request->all());
        }

        $users = User::where('is_worker', '1')->paginate(15);

        if ($request->ajax()) {
            return view('admin.worker.index_ajax', compact('users'));
        } else {
            return view('admin.worker.index', compact('users'));
        }
    }
<<<<<<< HEAD
=======

    public function form_update_worker(Worker $worker) {
        return view('admin.worker.edit');
    }

    // кабинет - статистика работников
    public function static_workers() {
        return;
    }

>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
