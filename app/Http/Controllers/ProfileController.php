<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Comment;
use App\Models\Pin;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $mine = Pin::where('user_id', $user->id)->withCount(['comments', 'reactions'])->latest()->get();

        // Saved list only shows memories this user is STILL allowed to see.
        $savedIds = $user->savedPins()->pluck('pins.id');
        $saved = Pin::visibleTo($user)->with('user:id,name')->whereIn('id', $savedIds)->latest()->get();

        $stats = [
            'memories' => $mine->count(),
            'saved' => $saved->count(),
            'comments' => Comment::where('user_id', $user->id)->count(),
            'reactions' => Reaction::whereIn('pin_id', $mine->pluck('id'))->where('user_id', '!=', $user->id)->count(),
        ];
        $byVis = $mine->groupBy('visibility')->map->count();

        return view('profile.edit', compact('user', 'mine', 'saved', 'stats', 'byVis'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    public function avatar(Request $request): RedirectResponse
    {
        $request->validateWithBag('avatar', [
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.image' => 'Please choose a JPG, PNG or WEBP image.',
            'avatar.mimes' => 'Please choose a JPG, PNG or WEBP image.',
            'avatar.max' => 'That photo is larger than 2 MB.',
        ]);

        $user = $request->user();
        $new = $request->file('avatar')->store('avatars', 'public');
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        $user->forceFill(['avatar_path' => $new])->save();

        return redirect()->route('profile.edit')->with('status', 'avatar-updated');
    }

    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->forceFill(['avatar_path' => null])->save();
        }

        return redirect()->route('profile.edit')->with('status', 'avatar-removed');
    }

    public function privacy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'default_visibility' => ['required', Rule::in(PinController::VISIBILITIES)],
        ]);
        $request->user()->forceFill($data)->save();

        return redirect()->route('profile.edit')->with('status', 'privacy-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
            'confirm' => ['required', 'in:DELETE'],
        ], [
            'confirm.required' => 'Type DELETE to confirm.',
            'confirm.in' => 'Type DELETE exactly to confirm.',
        ]);

        $user = $request->user();

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['password' => 'You are the only administrator. Make another account an administrator before deleting this one.'], 'userDeletion');
        }

        // remove uploaded files, then the account (the database removes the rest)
        Pin::where('user_id', $user->id)->whereNotNull('photo_path')->pluck('photo_path')
            ->each(fn ($p) => Storage::disk('public')->delete($p));
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}