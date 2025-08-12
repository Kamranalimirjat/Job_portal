@extends('layouts.app')

@section('content')
<div class="card p-4">
  <h3>{{ $job->title }}</h3>
  <p><strong>Company:</strong> {{ $job->employer->company ?? $job->employer->name }}</p>
  <p><strong>Location:</strong> {{ $job->location }}</p>
  <p><strong>Salary:</strong> {{ $job->salary_min }} - {{ $job->salary_max }}</p>
  <hr>
  <p>{!! nl2br(e($job->description)) !!}</p>

  @auth
    @if(auth()->user()->role == 'seeker')
      <hr>
      <h5>Apply for this job</h5>
      <form id="applyForm" action="{{ route('jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-2">
          <textarea name="cover_letter" class="form-control" placeholder="Cover letter (optional)"></textarea>
        </div>

        <div class="mb-3">
          <label for="resume" class="form-label">Upload Resume (PDF, DOCX)</label>
          <input type="file" name="resume" id="resume" class="form-control" accept=".pdf,.doc,.docx" required>
        </div>

        <button class="btn btn-success" type="submit">Apply</button>
      </form>
    @endif
  @else
    <p><a href="{{ route('login') }}">Login</a> to apply.</p>
  @endauth
</div>
@endsection

@push('scripts')
<script>
$('#applyForm').on('submit', function(e){
  e.preventDefault();
  
  var url = $(this).attr('action');
  var formData = new FormData(this); // File + form data

  $.ajax({
      url: url,
      type: 'POST',
      data: formData,
      contentType: false, // Important for file
      processData: false, // Don't process
      success: function(res){
          alert(res.message);
      },
      error: function(xhr){
          alert(xhr.responseJSON?.message || 'Error');
      }
  });
});
</script>
@endpush
