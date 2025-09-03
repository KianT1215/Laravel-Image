@extends('layout')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white"><h5 class="mb-0">Update Blog</h5></div>
      <div class="card-body">
        <form method="POST" action="{{ route('blogs.update',$blog) }}" enctype="multipart/form-data" class="vstack gap-3">
          @csrf @method('PUT')
          <div>
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ old('title',$blog->title) }}" class="form-control" required>
            @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          <div>
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="4" required>{{ old('content',$blog->content) }}</textarea>
            @error('content')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          <div>
            <label class="form-label">Image</label>
            @if($blog->image)
              <div class="mb-2"><img src="{{ asset('storage/'.$blog->image) }}" style="max-width:260px;border-radius:.75rem"></div>
            @endif
            <input type="file" name="image" class="form-control">
            @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary">Save Changes</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-light border">Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection