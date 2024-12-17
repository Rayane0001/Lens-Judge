<!-- Create test page for a challenge -->
<form action="{{ route('tests.store', $challenge->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <!-- Test name input field -->
        <label for="name">Test Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>
    <div class="form-group">
        <!-- Input file upload field -->
        <label for="file_in">Input File (.in)</label>
        <input type="file" name="file_in" id="file_in" class="form-control" required>
    </div>
    <div class="form-group">
        <!-- Answer file upload field -->
        <label for="file_ans">Answer File (.ans)</label>
        <input type="file" name="file_ans" id="file_ans" class="form-control" required>
    </div>
    <!-- Submit button to save the test -->
    <button type="submit" class="btn btn-primary">Save Test</button>
</form>
