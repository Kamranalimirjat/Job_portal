<!-- <form method="POST" action="{{ route('jobs.apply', $job->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="cover_letter" class="form-label">Cover Letter</label>
        <textarea name="cover_letter" id="cover_letter" class="form-control" rows="4" placeholder="Write your cover letter here..."></textarea>
    </div>

    <div class="mb-3">
        <label for="resume" class="form-label">Upload Resume (PDF, DOCX)</label>
        <input type="file" name="resume" id="resume" class="form-control" accept=".pdf,.doc,.docx" required>
    </div>

    <button type="submit" class="btn btn-primary">Submit Application</button>
</form> -->

<form method="POST" action="{{ route('jobs.apply', $job->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="cover_letter" class="form-label">Cover Letter</label>
        <textarea name="cover_letter" id="cover_letter" class="form-control" rows="4" placeholder="Write your cover letter here..."></textarea>
    </div>

    <div class="mb-3">
        <label for="resume" class="form-label">Upload Resume (PDF, DOCX)</label>
        <input type="file" name="resume" id="resume" class="form-control" accept=".pdf,.doc,.docx" required>
    </div>

    <button type="submit" class="btn btn-primary">Submit Application</button>
</form>
