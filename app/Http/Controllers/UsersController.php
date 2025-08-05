<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::query()->orderBy('name')->get();

        return Inertia::render('Users/Index', compact('users'));
    }

    /**
     * Display the user's profile form.
     */
    public function create(): Response
    {
        return Inertia::render('Users/Create');
    }

    /**
     * Update the user's profile information.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return Redirect::route('users.index');
    }

    /**
     * Display the user's profile form.
     */
    public function edit($id): Response
    {
        $user = User::query()->findOrFail($id);

        return Inertia::render('Users/Edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(UserRequest $request, $id): RedirectResponse
    {
        $user = User::query()->findOrFail($id);

        $user->update($request->validated());

        return Redirect::route('users.index');
    }

    /**
     * Delete the user's account.
     */
    public function destroy($id)
    {
        $user = User::query()->findOrFail($id);

        $user->delete();

        return redirect()->back();
    }
}
