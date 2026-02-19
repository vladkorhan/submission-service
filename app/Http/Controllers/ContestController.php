<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContestRequest;
use App\Http\Requests\UpdateContestRequest;
use App\Models\Contest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContestController extends Controller
{
    public function index(): View
    {
        $contests = Contest::query()->latest()->paginate(15);

        return view('contests.index', compact('contests'));
    }

    public function create(): View
    {
        return view('contests.create');
    }

    public function store(StoreContestRequest $request): RedirectResponse
    {
        Contest::create(array_merge($request->validated(), [
            'is_active' => $request->boolean('is_active'),
        ]));

        return redirect()->route('admin.contests.index')
            ->with('success', 'Contest created successfully.');
    }

    public function show(Contest $contest): View
    {
        return view('contests.show', compact('contest'));
    }

    public function edit(Contest $contest): View
    {
        return view('contests.edit', compact('contest'));
    }

    public function update(UpdateContestRequest $request, Contest $contest): RedirectResponse
    {
        $contest->update(array_merge($request->validated(), [
            'is_active' => $request->boolean('is_active'),
        ]));

        return redirect()->route('admin.contests.index')
            ->with('success', 'Contest updated successfully.');
    }

    public function destroy(Contest $contest): RedirectResponse
    {
        $contest->delete();

        return redirect()->route('admin.contests.index')
            ->with('success', 'Contest deleted successfully.');
    }
}
