<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Child;

class ParentsController extends Controller
{
    private function authorizeModerator()
    {
        if (!auth()->user()->isModerator()) {
            abort(403, 'Brak uprawnień.');
        }
    }

    public function index()
    {
        $this->authorizeModerator();
        return view('admin.parents');
    }

    public function list(Request $request)
    {
        $this->authorizeModerator();

        $query = User::where('role', 'msc_user')
            ->where('is_active', true)
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->with(['groups']);
            }]);

        if ($s = $request->input('s')) {
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $parents = $query->orderBy('last_name')->get()->map(function ($u) {
            return [
                'id' => $u->id,
                'first_name' => $u->first_name,
                'last_name' => $u->last_name,
                'email' => $u->email,
                'phone' => $u->phone,
                'children' => $u->children->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'first_name' => $c->first_name,
                        'last_name' => $c->last_name,
                        'age' => $c->age,
                        'groups' => $c->groups->pluck('name')->toArray(),
                    ];
                }),
            ];
        });

        return response()->json($parents);
    }
}
