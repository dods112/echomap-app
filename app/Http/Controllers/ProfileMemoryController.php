<?php

namespace App\Http\Controllers;

use App\Models\Pin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileMemoryController extends Controller
{
    /** Only the owner can edit or delete a memory. The location itself is not editable (campus boundary stays enforced). */
    public function update(Request $request, Pin $pin): RedirectResponse
    {
        abort_unless($pin->user_id === $request->user()->id, 403);

        $data = $request->validateWithBag('memory', [
            'title' => ['required', 'string', 'max:70'],
            'place' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:500'],
            'theme' => ['required', Rule::in(PinController::THEMES)],
            'visibility' => ['required', Rule::in(PinController::VISIBILITIES)],
        ]);

        $pin->update($data);

        return redirect()->route('profile.edit')->with('status', 'memory-updated');
    }

    public function destroy(Request $request, Pin $pin): RedirectResponse
    {
        abort_unless($pin->user_id === $request->user()->id, 403);

        if ($pin->photo_path) {
            Storage::disk('public')->delete($pin->photo_path);
        }
        $pin->delete();

        return redirect()->route('profile.edit')->with('status', 'memory-deleted');
    }
}