<x-layout title="Dashboard">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Clinical documentation overview</p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Sessions', 'value' => $totalSessions, 'color' => 'text-white', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['label' => 'Reports Generated', 'value' => $totalReports, 'color' => 'text-brand', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['label' => 'Completed', 'value' => $completedReports, 'color' => 'text-clinical-success', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Pending Review', 'value' => $pendingReview, 'color' => 'text-clinical-warm', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Generating', 'value' => $generating, 'color' => 'text-clinical', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
        ] as $kpi)
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <div class="flex items-center gap-3 mb-3">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $kpi['icon'] }}"/></svg>
                <p class="text-xs text-gray-500 uppercase tracking-wider">{{ $kpi['label'] }}</p>
            </div>
            <p class="text-2xl font-bold {{ $kpi['color'] }}">{{ $kpi['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">

        {{-- Session Types --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Sessions by Type</h3>
            <div class="space-y-3">
                @php
                    $typeLabels = ['initial_eval' => 'Initial Evaluation', 'follow_up' => 'Follow-Up', 'crisis' => 'Crisis', 'court_ordered' => 'Court-Ordered'];
                    $typeColors = ['initial_eval' => 'bg-brand', 'follow_up' => 'bg-clinical', 'crisis' => 'bg-clinical-danger', 'court_ordered' => 'bg-clinical-warm'];
                    $maxType = max(1, $sessionsByType->max());
                @endphp
                @foreach($typeLabels as $key => $label)
                @php $count = $sessionsByType[$key] ?? 0; @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400">{{ $label }}</span>
                        <span class="text-xs text-white font-medium">{{ $count }}</span>
                    </div>
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $typeColors[$key] }} h-full rounded-full transition-all" style="width: {{ ($count / $maxType) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Report Types --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Reports by Type</h3>
            <div class="space-y-3">
                @php
                    $rptLabels = ['psychological_evaluation' => 'Psych Evaluation', 'progress_note' => 'Progress Note', 'treatment_plan' => 'Treatment Plan', 'risk_assessment' => 'Risk Assessment'];
                    $rptColors = ['psychological_evaluation' => 'bg-brand', 'progress_note' => 'bg-clinical', 'treatment_plan' => 'bg-clinical-success', 'risk_assessment' => 'bg-clinical-danger'];
                    $maxRpt = max(1, $reportsByType->max());
                @endphp
                @foreach($rptLabels as $key => $label)
                @php $count = $reportsByType[$key] ?? 0; @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400">{{ $label }}</span>
                        <span class="text-xs text-white font-medium">{{ $count }}</span>
                    </div>
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $rptColors[$key] }} h-full rounded-full transition-all" style="width: {{ ($count / $maxRpt) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Risk Distribution --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Risk Level Distribution</h3>
            <div class="space-y-3">
                @php
                    $riskLabels = [1 => 'Low', 2 => 'Low-Moderate', 3 => 'Moderate', 4 => 'High', 5 => 'Critical'];
                    $riskColors = [1 => 'bg-clinical-success', 2 => 'bg-emerald-400', 3 => 'bg-clinical-warm', 4 => 'bg-orange-500', 5 => 'bg-clinical-danger'];
                    $maxRisk = max(1, $riskDistribution->max());
                @endphp
                @foreach($riskLabels as $level => $label)
                @php $count = $riskDistribution[$level] ?? 0; @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full {{ $riskColors[$level] }}"></div>
                            <span class="text-xs text-gray-400">{{ $label }}</span>
                        </div>
                        <span class="text-xs text-white font-medium">{{ $count }}</span>
                    </div>
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $riskColors[$level] }} h-full rounded-full transition-all" style="width: {{ $count > 0 ? max(8, ($count / $maxRisk) * 100) : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Sessions --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="px-6 py-4 border-b border-dark-border flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">Recent Sessions</h3>
            <a href="{{ route('sessions') }}" class="text-xs text-brand hover:text-brand-light transition-colors">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-dark-border">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Reports</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500"></th>
                </tr></thead>
                <tbody>
                    @php
                        $sessionTypeLabels = ['initial_eval' => 'Initial Eval', 'follow_up' => 'Follow-Up', 'crisis' => 'Crisis', 'court_ordered' => 'Court-Ordered'];
                        $statusStyles = [
                            'draft' => 'bg-gray-800 text-gray-400',
                            'processing' => 'bg-blue-900/30 text-blue-400',
                            'completed' => 'bg-emerald-900/30 text-emerald-400',
                            'reviewed' => 'bg-brand/20 text-brand',
                        ];
                    @endphp
                    @foreach($recentSessions as $session)
                    <tr class="border-b border-dark-border hover:bg-dark-hover transition-colors">
                        <td class="px-6 py-3">
                            <p class="text-gray-300 font-medium">{{ $session->client_name }}</p>
                            <p class="text-[10px] text-gray-600 font-mono">{{ $session->client_id_code ?? '—' }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $session->session_date->format('M j, Y') }}</td>
                        <td class="px-6 py-3">
                            <span class="text-xs text-gray-400">{{ $sessionTypeLabels[$session->session_type] ?? $session->session_type }}</span>
                        </td>
                        <td class="px-6 py-3">
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$session->status] ?? '' }}">{{ ucfirst($session->status) }}</span>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $session->reports->count() }}</td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('sessions.show', $session) }}" class="text-xs text-brand hover:text-brand-light">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-layout>
