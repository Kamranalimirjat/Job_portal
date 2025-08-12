@extends('layouts.app')

@section('content')
<div class="row mb-3">
  <div class="col-md-12">
    <form id="searchForm" class="row g-2">
      <div class="col-md-3">
        <input 
          name="q" 
          class="form-control" 
          placeholder="Search title or description" 
          value="{{ request('q') }}"
        >
      </div>

      <div class="col-md-2">
        <select name="category" class="form-select">
          <option value="">All categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-2">
        <input 
          name="location" 
          class="form-control" 
          placeholder="Location" 
          value="{{ request('location') }}"
        >
      </div>

      <div class="col-md-2">
        <input 
          name="salary_min" 
          type="number" 
          min="0" 
          class="form-control" 
          placeholder="Min salary"
          value="{{ request('salary_min') }}"
        >
      </div>

      <div class="col-md-1">
        <button class="btn btn-primary" type="submit">Search</button>
      </div>
    </form>
  </div>
</div>

<div id="jobs-list">
  @include('jobs.partials.list', ['jobs' => $jobs])
</div>
@endsection

@push('scripts')
<script>
$('#searchForm').on('submit', function(e){
  e.preventDefault();
  $.get("{{ route('jobs.index') }}", $(this).serialize(), function(html){
    $('#jobs-list').html(html);
  });
});
</script>
@endpush
