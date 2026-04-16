@extends('admin.layout')

@section('title', 'খরচের ক্যাটাগরি')

@section('admin_content')
<div class="grid grid-1-2">
    <!-- Add Category -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">নতুন ক্যাটাগরি যুক্ত করুন</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ক্যাটাগরি নাম *</label>
                <input type="text" name="name" class="form-control" required placeholder="উদা: ডেকোরেশন">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">সংরক্ষণ করুন</button>
        </form>
    </div>

    <!-- Category List -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">বিদ্যমান ক্যাটাগরি সমূহ</h3>
        <table>
            <thead>
                <tr>
                    <th>সিরিয়াল</th>
                    <th>নাম</th>
                    <th>যুক্ত করা হয়েছে</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $key => $category)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td style="font-weight: 600;">{{ $category->name }}</td>
                    <td>{{ $category->created_at->format('d M, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 2rem;">কোনো ক্যাটাগরি পাওয়া যায়নি।</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
