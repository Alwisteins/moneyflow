@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Top cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg p-6 shadow-sm border">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500">Account Balance</p>
                            <h2 class="text-3xl font-bold text-blue-600 mt-2" id="balance-display">
                                ${{ number_format($balance, 2) }}</h2>
                            <p class="text-xs text-gray-400 mt-1">Your current available balance</p>
                        </div>
                        <div class="text-sm text-gray-400">
                            <!-- optional icon area -->
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-sm border">
                    <p class="text-sm text-gray-500">Total Income</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-2">${{ number_format($totalIncome, 2) }}</h2>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ $incomeChange >= 0 ? '+' . $incomeChange . '%' : $incomeChange . '%' }} from last month</p>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-lg p-6 shadow-sm border">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">Recent Transactions</h3>
                    <a href="#" class="text-sm text-blue-600 hover:underline">View All</a>
                </div>

                @if ($recentTransactions->isEmpty())
                    <p class="text-gray-500">No recent transactions.</p>
                @else
                    <ul class="space-y-3">
                        @foreach ($recentTransactions as $t)
                            <li class="flex justify-between items-center p-3 rounded border">
                                <div>
                                    <div class="text-sm font-medium">{{ ucfirst($t->type) }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->description ?? '—' }}</div>
                                </div>
                                <div class="text-right">
                                    <div
                                        class="font-semibold {{ $t->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $t->type === 'income' ? '+' : '-' }}${{ number_format($t->amount, 2) }}
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $t->created_at->diffForHumans() }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Right: Add Transaction form -->
        <div>
            <div class="bg-white rounded-lg p-6 shadow-sm border">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Add Transaction</h3>

                @if ($errors->any())
                    <div class="mb-4">
                        <div class="bg-red-100 border border-red-200 text-red-800 px-3 py-2 rounded">
                            <ul class="text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>- {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('transactions.store') }}" method="POST" id="transaction-form">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm text-gray-600 mb-1">Type</label>
                        <select name="type" required class="w-full border rounded p-2 focus:ring-blue-500">
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm text-gray-600 mb-1">Amount</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">$</span>
                            <input type="text" name="amount" id="amount-input" required
                                class="pl-8 w-full border rounded p-2 focus:ring-blue-500" placeholder="0.00">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm text-gray-600 mb-1">Description</label>
                        <input type="text" name="description" class="w-full border rounded p-2 focus:ring-blue-500"
                            placeholder="What's this for?">
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md">
                        Add Transaction
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Format input currency as user types (simple)
        const amountInput = document.getElementById('amount-input');

        function parseNumber(value) {
            // remove non-digit except dot
            return value.replace(/[^0-9.]/g, '');
        }

        function formatCurrency(value) {
            const n = parseFloat(value || 0);
            if (isNaN(n)) return '0.00';
            return new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(n);
        }

        amountInput && amountInput.addEventListener('input', function(e) {
            const caret = this.selectionStart;
            const raw = parseNumber(this.value);
            this.value = formatCurrency(raw);
            // optionally set caret to end
        });

        // Ensure submitted amount is plain number
        document.getElementById('transaction-form').addEventListener('submit', function(e) {
            const raw = amountInput.value.replace(/,/g, '');
            amountInput.value = raw;
        });
    </script>
@endpush
