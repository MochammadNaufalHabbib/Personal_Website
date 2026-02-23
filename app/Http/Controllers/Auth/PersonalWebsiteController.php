<?php

namespace App\Http\Controllers;

use App\Models\PersonalProfile;
use App\Models\PersonalSkill;
use App\Models\PersonalEducation;
use App\Models\PersonalPortfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalWebsiteController extends Controller
{
    /**
     * Menampilkan halaman utama personal website (publik)
     */
    public function index()
    {
        $profile = PersonalProfile::first();
        $skills = PersonalSkill::orderBy('order')->get();
        $educations = PersonalEducation::orderBy('order', 'desc')->get();
        $portfolios = PersonalPortfolio::orderBy('order')->get();

        return view('personal.index', compact('profile', 'skills', 'educations', 'portfolios'));
    }

    /**
     * Menampilkan halaman edit data (membutuhkan login)
     */
    public function edit()
    {
        $profile = PersonalProfile::first();
        $skills = PersonalSkill::orderBy('order')->get();
        $educations = PersonalEducation::orderBy('order', 'desc')->get();
        $portfolios = PersonalPortfolio::orderBy('order')->get();

        return view('personal.edit', compact('profile', 'skills', 'educations', 'portfolios'));
    }

    /**
     * Update data profile
     */
    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'github' => 'nullable|string',
            'instagram' => 'nullable|string',
        ]);

        $profile = PersonalProfile::first();
        
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($profile && $profile->photo) {
                Storage::delete($profile->photo);
            }
            $data['photo'] = $request->file('photo')->store('personal/photos', 'public');
        }

        if ($profile) {
            $profile->update($data);
        } else {
            PersonalProfile::create($data);
        }

        return redirect()->route('personal.edit')->with('success', 'Profile updated successfully!');
    }

    /**
     * Tambah/Update skill
     */
    public function updateSkills(Request $request)
    {
        $skills = $request->input('skills', []);
        
        // Hapus skill yang tidak ada di request
        PersonalSkill::whereNotIn('id', collect($skills)->pluck('id')->filter())->delete();

        foreach ($skills as $skillData) {
            if (!empty($skillData['name'])) {
                if (!empty($skillData['id'])) {
                    $skill = PersonalSkill::find($skillData['id']);
                    if ($skill) {
                        $skill->update([
                            'name' => $skillData['name'],
                            'level' => $skillData['level'] ?? 0,
                            'category' => $skillData['category'] ?? null,
                            'order' => $skillData['order'] ?? 0,
                        ]);
                    }
                } else {
                    PersonalSkill::create([
                        'name' => $skillData['name'],
                        'level' => $skillData['level'] ?? 0,
                        'category' => $skillData['category'] ?? null,
                        'order' => $skillData['order'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('personal.edit')->with('success', 'Skills updated successfully!');
    }

    /**
     * Tambah/Update education
     */
    public function updateEducations(Request $request)
    {
        $educations = $request->input('educations', []);
        
        PersonalEducation::whereNotIn('id', collect($educations)->pluck('id')->filter())->delete();

        foreach ($educations as $eduData) {
            if (!empty($eduData['institution'])) {
                if (!empty($eduData['id'])) {
                    $edu = PersonalEducation::find($eduData['id']);
                    if ($edu) {
                        $edu->update([
                            'institution' => $eduData['institution'],
                            'degree' => $eduData['degree'],
                            'major' => $eduData['major'] ?? null,
                            'start_year' => $eduData['start_year'],
                            'end_year' => $eduData['end_year'] ?? null,
                            'is_current' => $eduData['is_current'] ?? false,
                            'order' => $eduData['order'] ?? 0,
                        ]);
                    }
                } else {
                    PersonalEducation::create([
                        'institution' => $eduData['institution'],
                        'degree' => $eduData['degree'],
                        'major' => $eduData['major'] ?? null,
                        'start_year' => $eduData['start_year'],
                        'end_year' => $eduData['end_year'] ?? null,
                        'is_current' => $eduData['is_current'] ?? false,
                        'order' => $eduData['order'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('personal.edit')->with('success', 'Education updated successfully!');
    }

    /**
     * Tambah/Update portfolio
     */
    public function updatePortfolios(Request $request)
    {
        $portfolios = $request->input('portfolios', []);
        
        PersonalPortfolio::whereNotIn('id', collect($portfolios)->pluck('id')->filter())->delete();

        foreach ($portfolios as $portData) {
            if (!empty($portData['title'])) {
                $updateData = [
                    'title' => $portData['title'],
                    'description' => $portData['description'] ?? null,
                    'link' => $portData['link'] ?? null,
                    'category' => $portData['category'] ?? null,
                    'order' => $portData['order'] ?? 0,
                ];

                // Handle image upload
                if (!empty($portData['image_id'])) {
                    $image = PersonalPortfolio::find($portData['id']);
                    if ($image && $image->image && $portData['image'] !== $image->image) {
                        Storage::delete($image->image);
                    }
                    if ($request->hasFile('images.' . $portData['image_id'])) {
                        $updateData['image'] = $request->file('images.' . $portData['image_id'])->store('personal/portfolios', 'public');
                    }
                }

                if (!empty($portData['id'])) {
                    $portfolio = PersonalPortfolio::find($portData['id']);
                    if ($portfolio) {
                        $portfolio->update($updateData);
                    }
                } else {
                    if ($request->hasFile('images.new')) {
                        $updateData['image'] = $request->file('images.new')->store('personal/portfolios', 'public');
                    }
                    PersonalPortfolio::create($updateData);
                }
            }
        }

        return redirect()->route('personal.edit')->with('success', 'Portfolio updated successfully!');
    }

    /**
     * Delete skill
     */
    public function deleteSkill($id)
    {
        $skill = PersonalSkill::findOrFail($id);
        $skill->delete();

        return redirect()->route('personal.edit')->with('success', 'Skill deleted successfully!');
    }

    /**
     * Delete education
     */
    public function deleteEducation($id)
    {
        $education = PersonalEducation::findOrFail($id);
        $education->delete();

        return redirect()->route('personal.edit')->with('success', 'Education deleted successfully!');
    }

    /**
     * Delete portfolio
     */
    public function deletePortfolio($id)
    {
        $portfolio = PersonalPortfolio::findOrFail($id);
        if ($portfolio->image) {
            Storage::delete($portfolio->image);
        }
        $portfolio->delete();

        return redirect()->route('personal.edit')->with('success', 'Portfolio deleted successfully!');
    }
}
