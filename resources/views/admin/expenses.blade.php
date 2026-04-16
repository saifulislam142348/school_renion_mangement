@extends('admin.layout')

@section('title', 'খরচসমূহ ম্যানেজমেন্ট')

@section('admin_content')
<div class="grid grid-auto">
    <!-- Add Expense -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; color: var(--dark);">নতুন খরচের বিবরণ যুক্ত করুন</h3>
        <form action="{{ route('admin.expenses.store') }}" method="POST">
            @csrf
            <div class="grid grid-3">
                <div class="form-group">
                    <label>ক্যাটাগরি *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>বিবরণ *</label>
                    <input type="text" name="description" class="form-control" required placeholder="উদা: ব্যানার প্রিন্টিং">
                </div>
                <div class="form-group">
                    <label>টাকার পরিমাণ *</label>
                    <input type="number" name="amount" class="form-control" required placeholder="১০০০">
                </div>
            </div>
            <div class="grid grid-1-2">
                <div class="form-group">
                    <label>তারিখ *</label>
                    <input type="date" name="expense_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>মন্তব্য</label>
                    <input type="text" name="remark" class="form-control" placeholder="কোনো তথ্য থাকলে লিখুন...">
                </div>
            </div>
            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">খরচ সেভ করুন</button>
            </div>
        </form>
    </div>

    <!-- Expense List -->
    <div class="card">
        <div class="admin-header-flex">
            <h3 style="color: var(--dark); margin-bottom: 0;">ব্যয়ের তালিকা</h3>
            <div class="admin-header-actions">
                <a href="{{ route('admin.expenses.export.pdf') }}" class="btn btn-primary" style="background: var(--error);"><i class="fas fa-file-pdf"></i> খরচ রিপোর্ট (PDF)</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ক্যাটাগরি</th>
                    <th>বিবরণ</th>
                    <th>পরিমাণ</th>
                    <th>মন্তব্য</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_date }}</td>
                    <td><span class="badge" style="background: rgba(30, 58, 138, 0.1); color: var(--primary);">{{ $expense->category->name }}</span></td>
                    <td style="font-weight: 600;">{{ $expense->description }}</td>
                    <td style="font-weight: 700; color: var(--error);">৳ {{ number_format($expense->amount, 2) }}</td>
                    <td style="font-size: 0.9rem; color: var(--gray);">{{ $expense->remark ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem;">কোনো ব্যয়ের রেকর্ড পাওয়া যায়নি।</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background: #f8fafc; font-weight: 800; font-size: 1.1rem;">
                    <td colspan="3" style="text-align: right;">মোট খরচ:</td>
                    <td style="color: var(--error);">৳ {{ number_format($expenses->sum('amount'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
