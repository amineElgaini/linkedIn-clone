<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // return view('profile.edit', [
        //     'user' => $request->user(),
        // ]);
        $user = Auth::user();
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

        return view('profile.edit', compact('profile'));
    }

    /**
     * Update the user's profile information.
     */


    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $data = $request->validated();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        if (!$user->profile) {
            return redirect()->back()->with('error', 'Profile not found.');
        }

        $profileData = [
            'bio' => $data['bio'] ?? null,
            'speciality' => $data['speciality'] ?? null,
            'company_name' => $data['company_name'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profile_photos', 'public');
            $profileData['photo'] = $path;

            if ($user->profile && $user->profile->photo) {
                \Storage::disk('public')->delete($user->profile->photo);
            }
        }

        // $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);
        $user->profile->update($profileData);


        return redirect()->back()->with('status', 'Profile updated successfully!');
    }


    // public function update(ProfileUpdateRequest $request): RedirectResponse
    // {
    //     $request->user()->fill($request->validated());

    //     if ($request->user()->isDirty('email')) {
    //         $request->user()->email_verified_at = null;
    //     }

    //     $request->user()->save();

    //     return Redirect::route('profile.edit')->with('status', 'profile-updated');
    // }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
