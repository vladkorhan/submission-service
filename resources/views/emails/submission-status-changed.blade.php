<p>Hello {{ $submission->user->name }},</p>

<p>Your submission <strong>{{ $submission->title }}</strong> status has changed
   from <strong>{{ $previousStatus }}</strong>
   to <strong>{{ $submission->status->value }}</strong>.</p>

<p>Log in to the platform to review the details.</p>
