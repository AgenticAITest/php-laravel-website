<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        $about = AboutSection::first();
        
        if (!$about) {
            $about = AboutSection::create([
                'title' => '',
                'content' => '',
                'image' => null,
                'button_text' => null,
                'button_link' => null
            ]);
        }
        
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = AboutSection::first();
        
        if (!$about) {
            $about = new AboutSection();
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|url|max:255'
        ]);

        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path('uploads/about/' . $about->image))) {
                unlink(public_path('uploads/about/' . $about->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/about'), $imageName);
            $validated['image'] = $imageName;
        }

        if ($about->exists) {
            $about->update($validated);
        } else {
            AboutSection::create($validated);
        }

        return redirect()->route('admin.about.edit')
            ->with('success', 'About section updated successfully.');
    }
}
