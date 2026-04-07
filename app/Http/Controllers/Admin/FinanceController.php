<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFeeRequest;
use App\Http\Requests\Admin\RegisterPaymentRequest;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Services\FeeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function __construct(private FeeService $feeService) {}

    // ── Pasqyra financiare (overview) ──────────────────────────────────
    public function index()
    {
        $month = now()->startOfMonth();

        $incomeMonth  = MembershipFee::where('status', 'paid')
            ->whereMonth('paid_at', $month->month)
            ->whereYear('paid_at', $month->year)
            ->sum('amount');

        $expenseMonth = Expense::whereMonth('expense_date', $month->month)
            ->whereYear('expense_date', $month->year)
            ->sum('amount');

        $overdueCount = MembershipFee::whereIn('status', ['delayed', 'critical'])->count();

        $overdueFees  = MembershipFee::with(['player.user', 'player.team'])
            ->whereIn('status', ['delayed', 'critical'])
            ->orderBy('due_date')
            ->take(6)
            ->get();

        $feeStats = [
            'paid'     => MembershipFee::where('status', 'paid')->count(),
            'unpaid'   => MembershipFee::where('status', 'unpaid')->count(),
            'delayed'  => MembershipFee::where('status', 'delayed')->count(),
            'critical' => MembershipFee::where('status', 'critical')->count(),
        ];

        // 6-month trend (income vs expenses)
        $trend = collect(range(5, 0))->map(function ($i) {
            $m = now()->subMonths($i);
            return [
                'label'   => $m->format('M Y'),
                'income'  => MembershipFee::where('status', 'paid')
                    ->whereMonth('paid_at', $m->month)
                    ->whereYear('paid_at', $m->year)
                    ->sum('amount'),
                'expense' => Expense::whereMonth('expense_date', $m->month)
                    ->whereYear('expense_date', $m->year)
                    ->sum('amount'),
            ];
        });

        return view('admin.finance.index', compact(
            'incomeMonth', 'expenseMonth', 'overdueCount',
            'overdueFees', 'feeStats', 'trend'
        ));
    }

    // ── Kuotat ────────────────────────────────────────────────────────
    public function fees(Request $request)
    {
        $query = MembershipFee::with(['player.user', 'player.team'])
            ->when($request->status,  fn($q) => $q->where('status', $request->status))
            ->when($request->team_id, fn($q) => $q->whereHas('player', fn($p) => $p->where('team_id', $request->team_id)))
            ->orderBy('due_date', 'desc');

        $fees = $query->paginate(25)->withQueryString();

        $stats = [
            'paid'     => MembershipFee::where('status', 'paid')->count(),
            'unpaid'   => MembershipFee::where('status', 'unpaid')->count(),
            'delayed'  => MembershipFee::where('status', 'delayed')->count(),
            'critical' => MembershipFee::where('status', 'critical')->count(),
            'collected'=> MembershipFee::where('status', 'paid')->sum('amount'),
            'pending'  => MembershipFee::whereIn('status', ['unpaid','delayed','critical'])->sum('amount'),
        ];

        $teams = Team::orderBy('name')->get();

        return view('admin.finance.fees', compact('fees', 'stats', 'teams'));
    }

    // ── Shpenzimet ───────────────────────────────────────────────────
    public function expenses(Request $request)
    {
        $query = Expense::with('approver')
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->status,   fn($q) => $q->where('status', $request->status))
            ->orderBy('expense_date', 'desc');

        $expenses = $query->paginate(25)->withQueryString();

        $stats = [
            'total'       => Expense::whereMonth('expense_date', now()->month)->sum('amount'),
            'salary'      => Expense::where('category', 'salary')->whereMonth('expense_date', now()->month)->sum('amount'),
            'equipment'   => Expense::where('category', 'equipment')->whereMonth('expense_date', now()->month)->sum('amount'),
            'other'       => Expense::whereNotIn('category', ['salary','equipment'])->whereMonth('expense_date', now()->month)->sum('amount'),
            'pending'     => Expense::where('status', 'pending')->count(),
        ];

        return view('admin.finance.expenses', compact('expenses', 'stats'));
    }

    public function storeExpense(Request $request)
    {
        $data = $request->validate([
            'description'  => 'required|string|max:255',
            'category'     => 'required|in:salary,equipment,travel,maintenance,other',
            'amount'       => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);
        $data['approved_by'] = auth()->id();
        $data['status']      = 'approved';

        Expense::create($data);
        return redirect()->route('admin.finance.expenses')->with('success', 'Shpenzimi u shtua.');
    }

    // ── Faturat ───────────────────────────────────────────────────────
    public function invoices(Request $request)
    {
        $query = Invoice::when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderBy('invoice_date', 'desc');

        $invoices = $query->paginate(25)->withQueryString();

        $stats = [
            'active'  => Invoice::whereIn('status', ['unpaid','overdue'])->count(),
            'paid'    => Invoice::where('status', 'paid')->count(),
            'overdue' => Invoice::where('status', 'overdue')->count(),
            'total'   => Invoice::sum('amount'),
        ];

        return view('admin.finance.invoices', compact('invoices', 'stats'));
    }

    public function storeInvoice(Request $request)
    {
        $data = $request->validate([
            'client'      => 'required|string|max:200',
            'description' => 'nullable|string',
            'amount'      => 'required|numeric|min:0.01',
            'due_date'    => 'required|date',
        ]);
        $data['invoice_date']    = today();
        $data['invoice_number']  = 'F-' . now()->year . '-' . str_pad(Invoice::count() + 1, 3, '0', STR_PAD_LEFT);
        $data['status']          = 'unpaid';

        Invoice::create($data);
        return redirect()->route('admin.finance.invoices')->with('success', 'Fatura u krijua.');
    }

    public function markInvoicePaid(Invoice $invoice)
    {
        $invoice->update(['status' => 'paid', 'paid_at' => today()]);
        return back()->with('success', 'Fatura u shënua si e paguar.');
    }

    // ── Raportet ──────────────────────────────────────────────────────
    public function reports(Request $request)
    {
        $months = collect(range(0, 11))->map(function ($i) {
            $m = now()->subMonths($i);
            return [
                'label'   => $m->format('M Y'),
                'month'   => $m->month,
                'year'    => $m->year,
                'income'  => MembershipFee::where('status', 'paid')
                    ->whereMonth('paid_at', $m->month)
                    ->whereYear('paid_at', $m->year)
                    ->sum('amount'),
                'expense' => Expense::whereMonth('expense_date', $m->month)
                    ->whereYear('expense_date', $m->year)
                    ->sum('amount'),
            ];
        });

        $seasonIncome  = MembershipFee::where('status', 'paid')->sum('amount');
        $seasonExpense = Expense::sum('amount');

        return view('admin.finance.reports', compact('months', 'seasonIncome', 'seasonExpense'));
    }

    // ── Fee CRUD (existing) ───────────────────────────────────────────
    public function show(MembershipFee $fee)
    {
        $fee->load(['player.user', 'player.team']);
        return view('admin.finance.show', compact('fee'));
    }

    public function store(StoreFeeRequest $request)
    {
        MembershipFee::create([
            ...$request->validated(),
            'discount' => $request->discount ?? 0,
            'status'   => 'unpaid',
        ]);
        return redirect()->route('admin.finance.fees')->with('success', 'Kuota u shtua.');
    }

    public function registerPayment(RegisterPaymentRequest $request, MembershipFee $fee)
    {
        $data = $request->validated();

        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('payments', 'public');
        }

        $this->feeService->registerPayment($fee, $data);
        return back()->with('success', 'Pagesa u regjistrua.');
    }
}
