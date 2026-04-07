<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\RegisterPaymentRequest;
use App\Http\Requests\Finance\StoreFeeRequest;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class FeeController extends Controller
{
    public function __construct(private FeeService $feeService) {}

    public function index(Request $request)
    {
        $query = MembershipFee::with('player.user', 'player.team');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('team_id')) {
            $query->whereHas('player', fn($q) => $q->where('team_id', $request->team_id));
        }
        if ($request->filled('search')) {
            $query->whereHas('player.user', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $fees = $query->orderBy('due_date')->paginate(20)->withQueryString();

        return view('finance.fees.index', compact('fees'));
    }

    public function create()
    {
        $players = Player::with('user', 'team')->get();
        return view('finance.fees.create', compact('players'));
    }

    public function store(StoreFeeRequest $request)
    {
        MembershipFee::create($request->validated());

        Cache::forget('finance_dashboard');

        return redirect()->route('finance.fees.index')->with('success', 'Kuota u shtua me sukses.');
    }

    public function show(MembershipFee $fee)
    {
        $fee->load('player.user', 'player.team');
        return view('finance.fees.show', compact('fee'));
    }

    public function registerPayment(RegisterPaymentRequest $request, MembershipFee $fee)
    {
        $data = $request->validated();

        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('fee-documents', 'public');
        }

        $this->feeService->registerPayment($fee, $data);

        Cache::forget('finance_dashboard');

        return back()->with('success', 'Pagesa u regjistrua me sukses.');
    }
}
