<?php

namespace App\Http\Controllers;


use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use App\Models\Category;
use App\Models\User;
class UserController extends Controller
{
    public function get(): JsonResponse
    {
        $users = User::query()
            ->with('categories:cateid,userid,catetitle')
            ->select('id', 'name', 'email', 'created_at')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'developer ' => 'Prum Rathna',
            'data' => $users,

        ], 200, [], JSON_PRETTY_PRINT);
    }

    public function getCategoryByUser(): JsonResponse
    {
        $categories = Category::query()
            ->with('user:id,name')
            ->whereNotNull('userid')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::query()
            ->select('id', 'name', 'email', 'email_verified_at', 'is_admin', 'created_at')
            ->latest()
            ->get();

        return view('user.users', compact('users'));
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
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()->route('users')->with('success', 'User added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
