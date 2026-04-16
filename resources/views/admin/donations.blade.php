@extends('admin.layout')

@section('title', 'ডোনার লিস্ট')

@section('admin_content')
<div class="card" style="margin-bottom: 2rem;">
    <div class="admin-header-flex">
        <h3 style="color: var(--dark); margin-bottom: 0;">সকল ডোনেশন এর তালিকা</h3>
        <div class="admin-header-actions">
            <a href="{{ route('admin.donations.export.pdf') }}" class="btn btn-primary" style="background: var(--error);"><i class="fas fa-file-pdf"></i> PDF ডাউনলোড করুন</a>
            <a href="{{ route('admin.donations.export.excel') }}" class="btn btn-primary" style="background: var(--success);"><i class="fas fa-file-excel"></i> Excel ডাউনলোড করুন</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>সিরিয়াল</th>
                <th>নাম</th>
                <th>ফোন</th>
                <th>ব্যাচ</th>
                <th>পরিমাণ</th>
                <th>মেথড</th>
                <th>কাকে দিয়েছেন</th>
                <th>তারিখ</th>
                <th>মন্তব্য</th>
                <th>স্ট্যাটাস</th>
                <th>অ্যাকশন</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $key => $donation)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td style="font-weight: 600;">{{ $donation->name }}</td>
                <td>{{ $donation->phone }}</td>
                <td><span class="badge" style="background: #e2e8f0; color: var(--dark);">{{ $donation->batch }}</span></td>
                <td style="font-weight: 700; color: var(--primary);">৳ {{ number_format($donation->amount, 2) }}</td>
                <td>{{ $donation->payment_method }}</td>
                <td>{{ $donation->given_to }}</td>
                <td>{{ $donation->created_at->format('d M, Y') }}</td>
                <td style="font-size: 0.9rem; color: var(--gray);">{{ $donation->remark ?? '-' }}</td>
                <td>
                    @if($donation->status === 'accepted')
                        <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">গৃহীত</span>
                    @else
                        <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: var(--accent);">পেন্ডিং</span>
                    @endif
                </td>
                <td>
                    @if($donation->status !== 'accepted')
                    <div style="display: flex; gap: 0.5rem;">
                        <form action="{{ route('admin.donations.accept', $donation) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background: var(--success);" onclick="return confirm('ডোনেশনটি গ্রহণ করতে চান?')">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.donations.destroy', $donation) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background: var(--error);" onclick="return confirm('এই ডোনেশনটি বাতিল ও মুছে ফেলতে চান?')">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                    @else
                        <span style="color: var(--success); font-weight: bold;"><i class="fas fa-check-circle"></i></span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="text-align: center; padding: 3rem;">কোনো ডোনেশন রেকর্ড পাওয়া যায়নি।</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f8fafc; font-weight: 800; font-size: 1.1rem;">
                <td colspan="4" style="text-align: right;">মোট গৃহীত ডোনেশন:</td>
                <td style="color: var(--primary);">৳ {{ number_format($donations->where('status', 'accepted')->sum('amount'), 2) }}</td>
                <td colspan="6"></td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
