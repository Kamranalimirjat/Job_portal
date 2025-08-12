<div class="row">
  @forelse($jobs as $job)
    <div class="col-md-12 mb-3">
      <div class="card p-3">
        <h5><a href="{{ route('jobs.show',$job->id) }}">{{ $job->title }}</a></h5>
        <p class="mb-1"><strong>Company:</strong> {{ $job->employer->company ?? $job->employer->name }}</p>
        <p class="mb-1"><strong>Location:</strong> {{ $job->location }}</p>
        <p class="mb-1"><strong>Salary:</strong> {{ $job->salary_min }} - {{ $job->salary_max }}</p>
        <p class="text-muted">{{ Str::limit($job->description, 150) }}</p>
      </div>
    </div>
  @empty
    <div class="col-12"><div class="alert alert-info">No jobs found</div></div>
  @endforelse
</div>

<div class="mt-3">
  {{ $jobs->links() }}
</div>
