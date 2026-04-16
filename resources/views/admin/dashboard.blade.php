@extends('admin.layout')

@section('title', 'ড্যাশবোর্ড সারসংক্ষেপ')

@section('admin_content')
<div class="grid grid-3" style="margin-bottom: 3rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(30, 58, 138, 0.1); color: var(--primary);">
            <i class="fas fa-wallet"></i>
        </div>
        <div>
            <p style="color: var(--gray); font-size: 0.9rem;">মোট কালেকশন</p>
            <h2 style="font-size: 1.8rem;">৳ {{ number_format($total_collection, 2) }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--error);">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div>
            <p style="color: var(--gray); font-size: 0.9rem;">মোট খরচ</p>
            <h2 style="font-size: 1.8rem;">৳ {{ number_format($total_expense, 2) }}</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div>
            <p style="color: var(--gray); font-size: 0.9rem;">বর্তমান ব্যালেন্স</p>
            <h2 style="font-size: 1.8rem;">৳ {{ number_format($balance, 2) }}</h2>
        </div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom: 3rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-light);">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <p style="color: var(--gray); font-size: 0.9rem;">মোট ডোনার</p>
            <h2 style="font-size: 1.8rem;">{{ $total_donations_count }} জন</h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--accent);">
            <i class="fas fa-file-invoice"></i>
        </div>
        <div>
            <p style="color: var(--gray); font-size: 0.9rem;">মোট খরচের এন্ট্রি</p>
            <h2 style="font-size: 1.8rem;">{{ $total_expenses_count }} টি</h2>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card" style="padding: 1.5rem;">
        <div class="admin-header-flex" style="margin-bottom: 1.5rem;">
            <h3 style="color: var(--dark); margin-bottom: 0;">সাম্প্রতিক ডোনেশন</h3>
            <a href="{{ route('admin.donations.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 0.9rem;">সব দেখুন</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>নাম</th>
                    <th>পরিমাণ</th>
                    <th>তারিখ</th>
                    <th>স্ট্যাটাস</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_donations as $donation)
                <tr>
                    <td>{{ $donation->name }}</td>
                    <td style="font-weight: 700;">৳ {{ number_format($donation->amount, 2) }}</td>
                    <td>{{ $donation->created_at->format('d M, Y') }}</td>
                    <td>
                        @if($donation->status === 'accepted')
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success); font-size: 0.75rem;">গৃহীত</span>
                        @else
                            <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: var(--accent); font-size: 0.75rem;">পেন্ডিং</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center;">কোনো তথ্য নেই</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="padding: 1.5rem;">
        <div class="admin-header-flex" style="margin-bottom: 1.5rem;">
            <h3 style="color: var(--dark); margin-bottom: 0;">সাম্প্রতিক খরচ</h3>
            <a href="{{ route('admin.expenses.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 0.9rem;">সব দেখুন</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>বিবরণ</th>
                    <th>পরিমাণ</th>
                    <th>তারিখ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_expenses as $expense)
                <tr>
                    <td>{{ $expense->description }}</td>
                    <td>৳ {{ number_format($expense->amount, 2) }}</td>
                    <td>{{ $expense->expense_date }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center;">কোনো তথ্য নেই</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
