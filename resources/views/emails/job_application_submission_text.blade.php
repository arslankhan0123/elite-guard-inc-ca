NEW JOB APPLICATION — ELITE GUARD INC.

Position: {{ $application->career->title ?? 'Not specified' }}
Name: {{ $application->name }}
Email: {{ $application->email }}
Phone: {{ $application->phone ?: 'Not provided' }}

Candidate message:
{{ $application->message ?: 'Not provided' }}

CV attached: {{ basename($application->cv_path) }}
