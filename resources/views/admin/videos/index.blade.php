@extends('layouts.admin')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Watch &amp; Cook Videos Management</h4>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Video
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th width="120">Thumbnail</th>
                        <th>Title</th>
                        <th>Added By</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th width="230">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                        <tr>
                            <td>{{ $video->id }}</td>
                            <td>
                                @if($video->thumbnail_url)
                                    <img src="{{ $video->thumbnail_url }}" width="96" height="60" style="object-fit:cover;border-radius:8px;">
                                @else
                                    <div class="bg-dark text-white d-flex align-items-center justify-content-center rounded" style="width:96px;height:60px;">
                                        <i class="fa fa-play-circle fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $video->title }}</strong></td>
                            <td>
                                {{ $video->user->name ?? '-' }}
                                <div class="small text-muted">{{ ucfirst($video->user->role ?? '') }}</div>
                            </td>
                            <td>{{ $video->category->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $video->isUpload() ? 'info text-dark' : 'secondary' }}">
                                    {{ $video->isUpload() ? 'Upload' : 'URL' }}
                                </span>
                            </td>
                            <td>{{ $video->duration ?? '-' }}</td>
                            <td>
                                @if($video->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($video->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#adminViewVideo{{ $video->id }}" title="Preview">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#adminEditVideo{{ $video->id }}" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </button>
                                @if($video->status !== 'approved')
                                    <a href="{{ route('admin.videos.approve', $video->id) }}" class="btn btn-success btn-sm" title="Approve">
                                        <i class="fa fa-check"></i>
                                    </a>
                                @endif
                                @if($video->status !== 'rejected')
                                    <a href="{{ route('admin.videos.reject', $video->id) }}" class="btn btn-warning btn-sm" title="Reject">
                                        <i class="fa fa-ban"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.videos.delete', $video->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this video?')" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No Watch &amp; Cook videos found. Click <strong>Add Video</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $videos->links() }}
        </div>
    </div>
</div>

@foreach($videos as $video)
    <!-- Preview Modal -->
    <div class="modal fade" id="adminViewVideo{{ $video->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">{{ $video->title }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="ratio ratio-16x9 mb-3 bg-black rounded overflow-hidden">
                        @if($video->isUpload())
                            <video controls preload="metadata">
                                <source src="{{ $video->video_source_url }}">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($video->embed_url)
                            <iframe src="{{ $video->embed_url }}" allowfullscreen></iframe>
                        @else
                            <video controls preload="metadata">
                                <source src="{{ $video->video_source_url }}">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </div>
                    <p class="mb-1">
                        <strong>Added By:</strong> {{ $video->user->name ?? '-' }} |
                        <strong>Category:</strong> {{ $video->category->name ?? 'General' }} |
                        <strong>Views:</strong> {{ $video->views }}
                    </p>
                    @if($video->description)
                        <p class="text-muted mt-2 mb-0">{{ $video->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="adminEditVideo{{ $video->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Cooking Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.videos.update', $video->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $video->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Duration</label>
                                <input type="text" name="duration" class="form-control" value="{{ $video->duration }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-control">
                                    <option value="approved" {{ $video->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="pending" {{ $video->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="rejected" {{ $video->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $video->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Video Source</label>
                            <select name="video_type" class="form-control admin-video-type-select" data-id="{{ $video->id }}">
                                <option value="url" {{ !$video->isUpload() ? 'selected' : '' }}>Video URL (YouTube / Vimeo / MP4)</option>
                                <option value="upload" {{ $video->isUpload() ? 'selected' : '' }}>Upload Video File</option>
                            </select>
                        </div>

                        <div class="mb-3" id="adminEditUrl{{ $video->id }}" style="{{ $video->isUpload() ? 'display:none;' : '' }}">
                            <label class="form-label fw-semibold">Video URL</label>
                            <input type="url" name="video_url" class="form-control" value="{{ !$video->isUpload() ? $video->video_path : '' }}">
                        </div>

                        <div class="mb-3" id="adminEditFile{{ $video->id }}" style="{{ !$video->isUpload() ? 'display:none;' : '' }}">
                            <label class="form-label fw-semibold">Upload New Video File (leave empty to keep current)</label>
                            <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/quicktime,video/ogg">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Change Thumbnail (Optional)</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Video</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.admin-video-type-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const id = this.dataset.id;
            const urlField = document.getElementById('adminEditUrl' + id);
            const fileField = document.getElementById('adminEditFile' + id);
            if (this.value === 'upload') {
                urlField.style.display = 'none';
                fileField.style.display = 'block';
            } else {
                urlField.style.display = 'block';
                fileField.style.display = 'none';
            }
        });
    });
});
</script>

@endsection
