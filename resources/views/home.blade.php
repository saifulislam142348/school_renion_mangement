@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero animate-fade">
        <div class="glass-card hero-content">
            <h1>Mogra Pals Union High School</h1>
            <p>SSC Batch 2014 – 12 Year Reunion</p>
            <div class="hero-actions">
                <a href="#donations" class="btn btn-secondary">ডোনেশন দিন</a>
                <a href="#posts" class="btn btn-primary" style="background: white; color: var(--primary);">ঘোষণা দেখুন</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container">
        <div class="grid" style="align-items: center;">
            <div>
                <h2 class="section-title" style="text-align: left;">পুনর্মিলনী ২০২৬</h2>
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">আমাদের স্কুলের স্মৃতি বিজড়িত দিনগুলোকে আবার নতুন করে স্মরণ করতে আমরা আয়োজন করছি "SSC Batch 2014 – 12 Year Reunion"। আমরা চাই আপনিও এই উৎসবের অংশ হোন।</p>
                <div class="card" style="border-left: 5px solid var(--secondary);">
                    <p><strong>তারিখ:</strong> 29 মে, ২০২৬ (ঈদুল আযহার ২য় দিন)</p>
                    <p><strong>স্থান:</strong> স্কুল প্রাঙ্গণ, মগরা পালস ইউনিয়ন উচ্চ বিদ্যালয়</p>
                </div>
            </div>
            <div style="text-align: center;">
                <img src="{{ asset('storage/reunion_banner.png') }}" alt="Reunion" style="width: 100%; border-radius: 20px; shadow: var(--shadow-lg);">
            </div>
        </div>
    </section>

    <!-- Donation Section -->
    <section id="donations" class="donation-section" style="background: var(--primary); color: white;">
        <div class="container">
            <h2 class="section-title" style="color: white;">ডোনেশন ফর্ম</h2>
            <div class="glass-card form-wrapper" style="max-width: 800px; margin: 0 auto; color: var(--dark);">
                @if(session('success'))
                    <div style="background: var(--success); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('donation.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>নাম *</label>
                        <input type="text" name="name" class="form-control" required placeholder="আপনার নাম">
                    </div>
                    <div class="form-group">
                        <label>ফোন নম্বর *</label>
                        <input type="text" name="phone" class="form-control" required placeholder="০১xxxxxxxxx">
                    </div>

                    <div class="form-group">
                        <label>ব্যাচ (ডিফল্ট: ২০১৪) *</label>
                        <input type="text" name="batch" class="form-control" value="2014" required>
                    </div>
                    <div class="form-group">
                        <label>টাকার পরিমাণ *</label>
                        <input type="number" name="amount" class="form-control" required placeholder="৫০০">
                    </div>

                    <div class="form-group">
                        <label>পেমেন্ট মেথড *</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Bkash">বিকাশ</option>
                            <option value="Nagad">নগদ</option>
                            <option value="Cash">নগদ টাকা (ক্যাশ)</option>
                            <option value="Bank">ব্যাংক ট্রান্সফার</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>কার কাছে দিয়েছেন? *</label>
                        <input type="text" name="given_to" class="form-control" required placeholder="নাম লিখুন">
                    </div>

                    <div class="form-group">
                        <label>মন্তব্য (যদি থাকে)</label>
                        <textarea name="remark" class="form-control" rows="3" placeholder="কিছু লিখতে চাইলে এখানে লিখুন..."></textarea>
                    </div>

                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" class="btn btn-secondary" style="width: 200px; font-size: 1.1rem;">সাবমিট করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Sponsors Section -->
    <section id="sponsors" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 5rem 0;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 4rem;">
                <h2 class="section-title" style="margin-bottom: 1rem;">গর্বিত স্পন্সরবৃন্দ</h2>
                <div style="width: 80px; height: 4px; background: var(--secondary); margin: 0 auto 1.5rem; border-radius: 2px;"></div>
                <p style="color: var(--gray); font-size: 1.1rem;">যাদের অসামান্য অবদানে আমাদের এই আয়োজন সম্ভব হচ্ছে</p>
            </div>
            
            @if($sponsors->count() > 0)
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2.5rem;">
                    @foreach($sponsors as $sponsor)
                        <div class="card sponsor-card">
                            <!-- Top Accent Line -->
                            <div class="sponsor-accent"></div>
                            
                            @if($sponsor->note)
                                <div class="sponsor-ribbon">
                                    {{ Str::limit($sponsor->note, 20) }}
                                </div>
                            @endif

                            @if($sponsor->logo)
                                <div style="height: 100px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="{{ $sponsor->name }}" style="max-height: 80px; max-width: 100%; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1)); transition: 0.3s;" class="sponsor-logo">
                                </div>
                            @else
                                <div style="height: 90px; width: 90px; margin: 0 auto 1.5rem; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 2.5rem; border: 2px dashed #cbd5e1; transition: 0.3s;" class="sponsor-logo">
                                    <i class="fas fa-handshake"></i>
                                </div>
                            @endif
                            <h3 style="font-weight: 800; color: var(--dark); font-size: 1.3rem;">{{ $sponsor->name }}</h3>
                            @if($sponsor->link)
                                <a href="{{ $sponsor->link }}" target="_blank" style="display: inline-block; margin-top: 1rem; color: var(--primary-light); font-weight: 600; text-decoration: none; font-size: 0.9rem;">ভিজিট করুন <i class="fas fa-external-link-alt" style="font-size: 0.8rem;"></i></a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 20px; border: 1px dashed #cbd5e1;">
                    <i class="fas fa-gem" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                    <p style="color: var(--gray); font-size: 1.1rem;">এখনো কোনো স্পন্সর যুক্ত করা হয়নি।</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Announcements Section -->
    <section id="posts" style="background: #f1f5f9; padding: 5rem 2rem;">
        <div class="container">
            <h2 class="section-title">সাম্প্রতিক ঘোষণা</h2>
            <div class="grid">
                @forelse($posts as $post)
                    <div class="card">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" style="width: 100%; border-radius: 10px; margin-bottom: 1rem;">
                        @endif
                        <h3 style="margin-bottom: 0.5rem; color: var(--primary);">{{ $post->title }}</h3>
                        <p style="color: var(--gray); margin-bottom: 1rem;">{{ Str::limit($post->content, 150) }}</p>
                        <a href="#" style="color: var(--primary-light); font-weight: 600; text-decoration: none;">বিস্তারিত পড়ুন →</a>
                    </div>
                @empty
                    <p style="text-align: center; grid-column: 1/-1; color: var(--gray);">কোনো ঘোষণা পাওয়া যায়নি।</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
