@extends('admin.layout')

@section('title', 'স্পন্সর ম্যানেজমেন্ট')

@section('admin_content')
<div class="grid" style="grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Add Sponsor -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">নতুন স্পন্সর যুক্ত করুন</h3>
        <form action="{{ route('admin.sponsors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>স্পনসরের নাম *</label>
                <input type="text" name="name" class="form-control" required placeholder="কোম্পানির নাম">
            </div>
            <div class="form-group">
                <label>লোগো (ঐচ্ছিক)</label>
                <input type="file" name="logo" class="form-control">
            </div>
            <div class="form-group">
                <label>ওয়েবসাইট লিংক (ঐচ্ছিক)</label>
                <input type="url" name="link" class="form-control" placeholder="https://example.com">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">যুক্ত করুন</button>
        </form>
    </div>

    <!-- Sponsor List -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">স্পন্সর তালিকা</h3>
        <table>
            <thead>
                <tr>
                    <th>লোগো</th>
                    <th>নাম</th>
                    <th>লিংক</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sponsors as $sponsor)
                <tr>
                    <td>
                        @if($sponsor->logo)
                            <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="Logo" style="height: 40px; border-radius: 5px;">
                        @else
                            <i class="fas fa-image" style="font-size: 1.5rem; color: #ddd;"></i>
                        @endif
                    </td>
                    <td style="font-weight: 600;">{{ $sponsor->name }}</td>
                    <td><a href="{{ $sponsor->link }}" target="_blank" style="color: var(--primary-light);">{{ $sponsor->link ?? '-' }}</a></td>
                    <td>
                        <form action="{{ route('admin.sponsors.destroy', $sponsor) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: var(--error); background: none; border: none; cursor: pointer;" onclick="return confirm('আপনি কি নিশ্চিত?')">
                                <i class="fas fa-trash"></i> মুছে ফেলুন
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem;">কোনো স্পন্সর পাওয়া যায়নি।</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
