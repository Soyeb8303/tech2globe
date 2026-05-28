<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Profile;
use App\Models\Education;

class ProfileController extends Controller
{
    /**
     * Create Profile Page
     */

    public function create()
    {
        return view('profile.create');
    }

    /**
     * Store Profile
     */

    public function store(Request $request)
    {
        /**
         * Validation
         */

        $request->validate([

            /**
             * Personal Information
             */

            'full_name' =>
                'required|string|max:255',

            'phone' =>
                'required|string|max:20',

            'dob' =>
                'required|date',

            'gender' =>
                'required',

            'address1' =>
                'required|string',

            'city' =>
                'required|string',

            'state' =>
                'required|string',

            'pincode' =>
                'required|string',

            'country' =>
                'required|string',

            'profile_photo' =>
                'required|image|mimes:jpg,jpeg,png|max:2048',

            /**
             * Education Information
             */

            'certificate_name.0' =>
                'required|string|max:255',

            'institute_name.0' =>
                'required|string|max:255',

            'completion_year.0' =>
                'required|digits:4',

            'certificate_file.0' =>
                'required|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        /**
         * Upload Profile Photo
         */

        $photo = null;

        if ($request->hasFile('profile_photo'))
        {
            $photo = $request->file('profile_photo')
                ->store('photos', 'public');
        }

        /**
         * Insert Profile
         */

        $profile = Profile::create([

            'user_id' =>
                Auth::id(),

            'full_name' =>
                $request->full_name,

            'phone' =>
                $request->phone,

            'dob' =>
                $request->dob,

            'gender' =>
                $request->gender,

            'address1' =>
                $request->address1,

            'address2' =>
                $request->address2,

            'city' =>
                $request->city,

            'state' =>
                $request->state,

            'pincode' =>
                $request->pincode,

            'country' =>
                $request->country,

            'profile_photo' =>
                $photo,
        ]);

        /**
         * Insert Education
         */

        foreach ($request->certificate_name as $key => $value)
        {
            $file = null;

            /**
             * Upload Certificate File
             */

            if (
                isset($request->certificate_file[$key]) &&
                $request->certificate_file[$key] != null
            )
            {
                $file = $request->certificate_file[$key]
                    ->store('certificates', 'public');
            }

            /**
             * Save Education Data
             */

            Education::create([

                'profile_id' =>
                    $profile->id,

                'certificate_name' =>
                    $request->certificate_name[$key],

                'institute_name' =>
                    $request->institute_name[$key],

                'completion_year' =>
                    $request->completion_year[$key],

                'certificate_file' =>
                    $file,
            ]);
        }

        /**
         * Redirect
         */

        return redirect('/dashboard')
            ->with(
                'success',
                'Profile Created Successfully'
            );
    }

    /**
     * Dashboard
     */

    public function dashboard()
    {
        /**
         * Admin Can View All Profiles
         */

        if (Auth::user()->role == 'admin')
        {
            $profiles = Profile::with([
                    'educations',
                    'user'
                ])
                ->latest()
                ->get();
        }

        /**
         * User Can View Own Profile
         */

        else
        {
            $profiles = Profile::where(
                    'user_id',
                    Auth::id()
                )
                ->with([
                    'educations',
                    'user'
                ])
                ->latest()
                ->get();
        }

        return view(
            'dashboard',
            compact('profiles')
        );
    }

    /**
     * View Profile
     */

    public function view($id)
    {
        $profile = Profile::with([
                'educations',
                'user'
            ])
            ->findOrFail($id);

        return view(
            'profile.view',
            compact('profile')
        );
    }

    /**
     * Edit Profile
     */

    public function edit($id)
    {
        $profile = Profile::with([
                'educations',
                'user'
            ])
            ->findOrFail($id);

        return view(
            'profile.edit',
            compact('profile')
        );
    }

    /**
     * Update Profile
     */

    public function update(Request $request, $id)
    {
        $request->validate([

            'full_name' =>
                'required|string|max:255',

            'phone' =>
                'required|string|max:20',

            'dob' =>
                'required|date',

            'gender' =>
                'required',

            'address1' =>
                'required',

            'city' =>
                'required',

            'state' =>
                'required',

            'pincode' =>
                'required',

            'country' =>
                'required',

            'profile_photo' =>
                'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $profile = Profile::findOrFail($id);

        /**
         * Old Photo
         */

        $photo = $profile->profile_photo;

        /**
         * Upload New Photo
         */

        if ($request->hasFile('profile_photo'))
        {
            $photo = $request->file('profile_photo')
                ->store('photos', 'public');
        }

        /**
         * Update Data
         */

        $profile->update([

            'full_name' =>
                $request->full_name,

            'phone' =>
                $request->phone,

            'dob' =>
                $request->dob,

            'gender' =>
                $request->gender,

            'address1' =>
                $request->address1,

            'address2' =>
                $request->address2,

            'city' =>
                $request->city,

            'state' =>
                $request->state,

            'pincode' =>
                $request->pincode,

            'country' =>
                $request->country,

            'profile_photo' =>
                $photo,
        ]);

        return redirect('/dashboard')
            ->with(
                'success',
                'Profile Updated Successfully'
            );
    }

    /**
     * Delete Profile
     */

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        /**
         * Delete Education Records
         */

        Education::where(
            'profile_id',
            $profile->id
        )->delete();

        /**
         * Delete Profile
         */

        $profile->delete();

        return redirect('/dashboard')
            ->with(
                'success',
                'Profile Deleted Successfully'
            );
    }
}