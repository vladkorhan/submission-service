<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Http\Requests\ChangeStatusRequest;
use App\Http\Requests\StoreSubmissionRequest;
use App\Http\Requests\UpdateSubmissionRequest;
use App\Models\Contest;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function __construct(private readonly SubmissionService $submissionService) {}

    public function index(): View
    {
        $user = auth()->user();

        $submissions = Submission::query()
            ->with(['user', 'contest'])
            ->when($user->isParticipant(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(15);

        return view('submissions.index', compact('submissions'));
    }

    public function create(): View
    {
        $this->authorize('create', Submission::class);

        $contests = Contest::query()->where('is_active', true)->get();

        return view('submissions.create', compact('contests'));
    }

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        $submission = $this->submissionService->create(
            $request->user(),
            $request->integer('contest_id'),
            $request->validated()
        );

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Submission created successfully.');
    }

    public function show(Submission $submission): View
    {
        $this->authorize('view', $submission);

        $submission->load(['user', 'contest', 'attachments', 'comments.user']);

        return view('submissions.show', compact('submission'));
    }

    public function edit(Submission $submission): View
    {
        $this->authorize('update', $submission);

        return view('submissions.edit', compact('submission'));
    }

    public function update(UpdateSubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $this->submissionService->update($submission, $request->validated());

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Submission updated successfully.');
    }

    public function submit(Submission $submission): RedirectResponse
    {
        $this->authorize('submit', $submission);

        try {
            $this->submissionService->submit($submission);
        } catch (\DomainException $e) {
            return back()->withErrors(['submit' => $e->getMessage()]);
        }

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Submission sent for review.');
    }

    public function changeStatus(ChangeStatusRequest $request, Submission $submission): RedirectResponse
    {
        $this->authorize('changeStatus', $submission);

        try {
            $this->submissionService->changeStatus(
                $submission,
                SubmissionStatus::from($request->validated('status'))
            );
        } catch (\DomainException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Status updated successfully.');
    }
}
