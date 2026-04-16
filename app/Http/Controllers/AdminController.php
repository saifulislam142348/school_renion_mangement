<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Donation;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Sponsor;
use App\Models\Post;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $total_collection = Donation::where('status', 'accepted')->sum('amount');
        $total_expense = Expense::sum('amount');
        $balance = $total_collection - $total_expense;
        
        $total_donations_count = Donation::where('status', 'accepted')->count();
        $total_expenses_count = Expense::count();

        $recent_donations = Donation::latest()->take(5)->get();
        $recent_expenses = Expense::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('total_collection', 'total_expense', 'balance', 'total_donations_count', 'total_expenses_count', 'recent_donations', 'recent_expenses'));
    }

    // Donations
    public function donations()
    {
        $donations = Donation::latest()->get();
        return view('admin.donations', compact('donations'));
    }

    public function acceptDonation(Donation $donation)
    {
        $donation->update(['status' => 'accepted']);
        return back()->with('success', 'Donation has been accepted successfully.');
    }

    public function destroyDonation(Donation $donation)
    {
        $donation->delete();
        return back()->with('success', 'Donation has been rejected and deleted.');
    }

    public function exportDonationsPdf()
    {
        $donations = Donation::where('status', 'accepted')->get();
        $pdf = Pdf::loadView('admin.reports.donations_pdf', compact('donations'));
        return $pdf->download('donor_list_' . date('Y-m-d') . '.pdf');
    }

    public function exportDonationsExcel()
    {
        return Excel::download(new \App\Exports\DonationExport, 'donor_list_' . date('Y-m-d') . '.xlsx');
    }

    // Categories
    public function categories()
    {
        $categories = ExpenseCategory::all();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        ExpenseCategory::create(['name' => $request->name]);
        return back()->with('success', 'Category added successfully.');
    }

    // Expenses
    public function expenses()
    {
        $expenses = Expense::with('category')->latest()->get();
        $categories = ExpenseCategory::all();
        return view('admin.expenses', compact('expenses', 'categories'));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
            'remark' => 'nullable|string',
        ]);

        Expense::create($validated);
        return back()->with('success', 'Expense recorded successfully.');
    }

    public function exportExpensesPdf()
    {
        $expenses = Expense::with('category')->get();
        $pdf = Pdf::loadView('admin.reports.expenses_pdf', compact('expenses'));
        return $pdf->download('expense_list_' . date('Y-m-d') . '.pdf');
    }

    public function exportExpensesExcel()
    {
        return Excel::download(new \App\Exports\ExpenseExport, 'expense_list_' . date('Y-m-d') . '.xlsx');
    }

    // Sponsors
    public function sponsors()
    {
        $sponsors = Sponsor::all();
        return view('admin.sponsors', compact('sponsors'));
    }

    public function storeSponsor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'link' => 'nullable|url',
        ]);

        $data = $request->only(['name', 'link']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('sponsors', 'public');
        }

        Sponsor::create($data);
        return back()->with('success', 'Sponsor added successfully.');
    }

    public function deleteSponsor(Sponsor $sponsor)
    {
        if ($sponsor->logo) {
            Storage::disk('public')->delete($sponsor->logo);
        }
        $sponsor->delete();
        return back()->with('success', 'Sponsor deleted.');
    }

    // Posts
    public function posts()
    {
        $posts = Post::latest()->get();
        return view('admin.posts', compact('posts'));
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'content']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);
        return back()->with('success', 'Announcement published.');
    }

    public function deletePost(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return back()->with('success', 'Post deleted.');
    }
}
