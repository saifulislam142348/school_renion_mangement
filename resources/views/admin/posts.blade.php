@extends('admin.layout')

@section('title', 'ঘোষণা ও পোস্ট ম্যানেজমেন্ট')

@section('admin_content')
<div class="grid grid-auto">
    <!-- Add Post -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">নতুন ঘোষণা বা পোস্ট পাবলিশ করুন</h3>
        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>শিরোনাম *</label>
                <input type="text" name="title" class="form-control" required placeholder="পোস্টের শিরোনাম">
            </div>
            <div class="form-group">
                <label>বিস্তারিত কন্টেন্ট *</label>
                <textarea name="content" class="form-control" rows="5" required placeholder="বিস্তারিত এখানে লিখুন..."></textarea>
            </div>
            <div class="form-group">
                <label>ছবি (ঐচ্ছিক)</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">পাবলিশ করুন</button>
            </div>
        </form>
    </div>

    <!-- Post List -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">প্রকাশিত পোস্ট সমূহ</h3>
        <div class="grid">
            @forelse($posts as $post)
                <div style="background: #f8fafc; border-radius: 15px; padding: 1.5rem; display: flex; gap: 1.5rem; align-items: start; border: 1px solid #e2e8f0;">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Post" style="width: 150px; height: 100px; object-fit: cover; border-radius: 10px;">
                    @endif
                    <div style="flex: 1;">
                        <h4 style="margin-bottom: 0.5rem; color: var(--primary);">{{ $post->title }}</h4>
                        <p style="font-size: 0.9rem; color: var(--gray); margin-bottom: 1rem;">{{ Str::limit($post->content, 120) }}</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.8rem; color: var(--gray);">{{ $post->created_at->format('d M, Y') }}</span>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: var(--error); background: none; border: none; cursor: pointer; font-size: 0.9rem;" onclick="return confirm('আপনি কি নিশ্চিত?')">
                                    <i class="fas fa-trash"></i> মুছে ফেলুন
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p style="text-align: center; color: var(--gray);">কোনো পোস্ট পাওয়া যায়নি।</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
