<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function films(): View
    {
        $films = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews', 'ratings'])
            ->orderByDesc('id')
            ->get();

        return view('admin.sections.films', compact('films'));
    }

    public function genders(): View
    {
        $genders = Gender::withCount('users')
            ->orderBy('id')
            ->get();

        return view('admin.sections.genders', compact('genders'));
    }

    public function users(): View
    {
        $users = User::with('gender')
            ->withCount(['reviews', 'ratings'])
            ->orderByDesc('id')
            ->get();

        return view('admin.sections.users', compact('users'));
    }

    public function reviews(): View
    {
        $reviews = Review::with(['film', 'user'])
            ->orderByDesc('id')
            ->get();

        return view('admin.sections.reviews', compact('reviews'));
    }

    public function ratings(): View
    {
        $ratings = Rating::with(['film', 'user'])
            ->orderByDesc('id')
            ->get();

        return view('admin.sections.ratings', compact('ratings'));
    }
}
