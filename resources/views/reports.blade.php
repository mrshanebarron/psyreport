<x-layout title="Reports">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Reports</h1>
        <p class="text-sm text-gray-500 mt-1">AI-generated clinical documentation</p>
    </div>

    <div x-data="{ typeFilter: 'all', statusFilter: 'all' }" class="space-y-4">
        <div class="flex gap-3">
            <select x-model="typeFilter" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-brand outline-none">
                <option value="all">All Types</option>
                <option value="psychological_evaluation">Psych Evaluation</option>
                <option value="progress_note">Progress Note</option>
                <option value="treatment_plan">Treatment Plan</option>
                <option value="risk_assessment">Risk Assessment</option>
            </select>
            <select x-model="statusFilter" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-brand outline-none">
                <option value="all">All Statuses</option>
                <option value="generating">Generating</option>
                <option value="draft">Draft</option>
                <option value="finalized">Finalized</option>
                <option value="signed">Signed</option>
            </select>
        </div>

        @php
            $rptTypeLabels = ['psychological_evaluation' => 'Psych Evaluation', 'progress_note' => 'Progress Note', 'treatment_plan' => 'Treatment Plan', 'risk_assessment' => 'Risk Assessment'];
            $rptTypeBadges = ['psychological_evaluation' => 'bg-brand/20 text-brand', 'progress_note' => 'bg-blue-900/30 text-blue-400', 'treatment_plan' => 'bg-emerald-900/30 text-emerald-400', 'risk_assessment' => 'bg-red-900/30 text-red-400'];
            $rptStatusStyles = ['generating' => 'bg-blue-900/30 text-blue-400', 'draft' => 'bg-amber-900/30 text-amber-400', 'finalized' => 'bg-emerald-900/30 text-emerald-400', 'signed' => 'bg-brand/20 text-brand'];
            $riskColors = [1 => 'text-emerald-400', 2 => 'text-emerald-400', 3 => 'text-amber-400', 4 => 'text-orange-400', 5 => 'text-red-400'];
            $riskLabels = [1 => 'Low', 2 => 'Low-Moderate', 3 => 'Moderate', 4 => 'High', 5 => 'Critical'];
        @endphp

        <div class="space-y-3">
            @foreach($reports as $report)
            <a
                href="{{ route('reports.show', $report) }}"
                x-show="(typeFilter === 'all' || typeFilter === '{{ $report->report_type }}') && (statusFilter === 'all' || statusFilter === '{{ $report->status }}')"
                class="block bg-dark-card rounded-xl border border-dark-border p-5 hover:bg-dark-hover transition-colors"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-white font-medium text-sm">{{ $report->title }}</h3>
                        </div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $rptTypeBadges[$report->report_type] ?? '' }}">{{ $rptTypeLabels[$report->report_type] ?? $report->report_type }}</span>
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $rptStatusStyles[$report->status] ?? '' }}">{{ ucfirst($report->status) }}</span>
                            @if($report->risk_level)
                            <span class="text-[10px] {{ $riskColors[$report->risk_level] ?? 'text-gray-400' }}">Risk: {{ $riskLabels[$report->risk_level] ?? $report->risk_level }}</span>
                            @endif
                        </div>
                        @if($report->summary)
                        <p class="text-xs text-gray-500 line-clamp-2">{{ Str::limit($report->summary, 200) }}</p>
                        @endif
                    </div>
                    <div class="flex-shrink-0 text-right">
                        <p class="text-xs text-gray-500">{{ $report->session->client_name }}</p>
                        <p class="text-[10px] text-gray-600">{{ $report->created_at->format('M j, Y') }}</p>
                        @if($report->signed_by)
                        <p class="text-[10px] text-brand mt-1">Signed</p>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

</x-layout>
