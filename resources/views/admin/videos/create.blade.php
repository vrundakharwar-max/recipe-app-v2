@extends('layouts.admin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <h4 class="mb-0">Add Watch &amp; Cook Video</h4>
                <a href="{{ route('admin.videos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Videos
                </a>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Video Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Homemade Butter Chicken Tutorial" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Duration</label>
                            <input type="text" name="duration" class="form-control" value="{{ old('duration') }}" placeholder="e.g. 12:30 or 15 min">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-control">
                                <option value="approved" {{ old('status', 'approved') === 'approved' ? 'selected' : '' }}>Approved (Publish Now)</option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief description of this cooking video...">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Video Source <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="video_type" id="adminTypeUrl" value="url" {{ old('video_type', 'url') === 'url' ? 'checked' : '' }}>
                                <label class="form-check-label" for="adminTypeUrl">Video URL (YouTube / Vimeo / MP4 link)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="video_type" id="adminTypeUpload" value="upload" {{ old('video_type') === 'upload' ? 'checked' : '' }}>
                                <label class="form-check-label" for="adminTypeUpload">Upload Video File</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="adminVideoUrlField">
                        <label class="form-label fw-semibold">Video URL <span class="text-danger">*</span></label>
                        <input type="url" name="video_url" class="form-control" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                        <small class="text-muted">Supports YouTube, YouTube Shorts, Vimeo, or direct .mp4 video links.</small>
                    </div>

                    <div class="mb-3" id="adminVideoFileField" style="display:none;">
                        <label class="form-label fw-semibold">Upload Video File <span class="text-danger">*</span></label>
                        <input type="file" name="video_file" id="adminVideoFileInput" class="form-control" accept="video/mp4,video/webm,video/quicktime,video/ogg">
                        <small class="text-muted">Allowed formats: MP4, WebM, MOV, OGG. Current server PHP upload limit: <strong>{{ ini_get('upload_max_filesize') }}</strong> (POST max: <strong>{{ ini_get('post_max_size') }}</strong>).</small>
                        <div id="adminVideoSizeWarning" class="alert alert-danger py-2 px-3 mt-2 small d-none"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Thumbnail Image (Optional)</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                        <small class="text-muted">If omitted for YouTube videos, the YouTube thumbnail is used automatically.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-plus-circle me-1"></i> Add Video
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeUrl = document.getElementById('adminTypeUrl');
    const typeUpload = document.getElementById('adminTypeUpload');
    const urlField = document.getElementById('adminVideoUrlField');
    const fileField = document.getElementById('adminVideoFileField');

    function toggleSource() {
        if (typeUpload.checked) {
            urlField.style.display = 'none';
            fileField.style.display = 'block';
        } else {
            urlField.style.display = 'block';
            fileField.style.display = 'none';
        }
    }

    typeUrl.addEventListener('change', toggleSource);
    typeUpload.addEventListener('change', toggleSource);
    toggleSource();

    const fileInput = document.getElementById('adminVideoFileInput');
    const sizeWarning = document.getElementById('adminVideoSizeWarning');
    const serverMaxStr = "{{ ini_get('upload_max_filesize') }}";
    const parseSizeToBytes = function (val) {
        const num = parseFloat(val);
        const unit = val.replace(/[0-9.]/g, '').toUpperCase();
        if (unit === 'G') return num * 1024 * 1024 * 1024;
        if (unit === 'M') return num * 1024 * 1024;
        if (unit === 'K') return num * 1024;
        return num;
    };
    const maxBytes = parseSizeToBytes(serverMaxStr);

    fileInput.addEventListener('change', function () {
        if (!this.files || !this.files.length) {
            sizeWarning.classList.add('d-none');
            return;
        }
        const fileBytes = this.files[0].size;
        const fileMB = (fileBytes / (1024 * 1024)).toFixed(2);
        if (fileBytes > maxBytes) {
            sizeWarning.innerHTML = '<strong>File too large!</strong> Selected video is <strong>' + fileMB + ' MB</strong>, but your PHP server limit is <strong>' + serverMaxStr + '</strong>. Restart server with <code>php -d upload_max_filesize=200M -d post_max_size=250M -d max_execution_time=300 -S 127.0.0.1:8000 -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php</code> or use a <strong>Video URL</strong> (YouTube/Vimeo/MP4).';
            sizeWarning.classList.remove('d-none');
        } else {
            sizeWarning.classList.add('d-none');
        }
    });
});
</script>

@endsection
