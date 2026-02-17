<x-layout title="Report — {{ $report->title }}">

    @php
        $rptTypeLabels = ['psychological_evaluation' => 'Psychological Evaluation', 'progress_note' => 'Progress Note', 'treatment_plan' => 'Treatment Plan', 'risk_assessment' => 'Risk Assessment'];
        $rptTypeBadges = ['psychological_evaluation' => 'bg-brand/20 text-brand', 'progress_note' => 'bg-blue-900/30 text-blue-400', 'treatment_plan' => 'bg-emerald-900/30 text-emerald-400', 'risk_assessment' => 'bg-red-900/30 text-red-400'];
        $rptStatusStyles = ['generating' => 'bg-blue-900/30 text-blue-400', 'draft' => 'bg-amber-900/30 text-amber-400', 'finalized' => 'bg-emerald-900/30 text-emerald-400', 'signed' => 'bg-brand/20 text-brand'];
        $riskColors = [1 => 'text-emerald-400 bg-emerald-900/30', 2 => 'text-emerald-400 bg-emerald-900/30', 3 => 'text-amber-400 bg-amber-900/30', 4 => 'text-orange-400 bg-orange-900/30', 5 => 'text-red-400 bg-red-900/30'];
        $riskLabels = [1 => 'Low', 2 => 'Low-Moderate', 3 => 'Moderate', 4 => 'High', 5 => 'Critical'];
    @endphp

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('reports') }}" class="hover:text-gray-300 transition-colors">Reports</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">{{ Str::limit($report->title, 60) }}</span>
    </div>

    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h1 class="text-xl font-bold text-white">{{ $report->title }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $rptTypeBadges[$report->report_type] ?? '' }}">{{ $rptTypeLabels[$report->report_type] ?? $report->report_type }}</span>
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $rptStatusStyles[$report->status] ?? '' }}">{{ ucfirst($report->status) }}</span>
                @if($report->risk_level)
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $riskColors[$report->risk_level] ?? '' }}">Risk: {{ $riskLabels[$report->risk_level] ?? $report->risk_level }}</span>
                @endif
            </div>
        </div>
        <div class="flex gap-2">
            @if($report->status === 'draft')
            <button class="bg-brand text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-brand-light transition-colors">Finalize Report</button>
            @elseif($report->status === 'finalized')
            <button class="bg-brand text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-brand-light transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Sign Report
            </button>
            @endif
            <button class="bg-dark-card border border-dark-border text-gray-400 text-sm font-medium px-4 py-2.5 rounded-lg hover:text-white hover:border-gray-600 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Export PDF
            </button>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Main report content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Generating state --}}
            @if($report->status === 'generating')
            <div class="bg-dark-card rounded-xl border border-dark-border p-8 text-center">
                <div class="inline-flex items-center gap-3 bg-blue-900/20 rounded-full px-5 py-2.5 mb-4">
                    <svg class="w-4 h-4 text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span class="text-sm text-blue-400 font-medium">AI Report Generation in Progress</span>
                </div>
                <p class="text-sm text-gray-500 max-w-md mx-auto">Analyzing session transcript, extracting clinical observations, cross-referencing diagnostic criteria, and generating structured report sections...</p>
                <div class="mt-6 max-w-xs mx-auto">
                    <div class="flex justify-between text-[10px] text-gray-600 mb-1.5">
                        <span>Processing</span>
                        <span>~2 minutes remaining</span>
                    </div>
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full animate-pulse" style="width: 65%"></div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Summary --}}
            @if($report->summary)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-3">Summary</h3>
                <p class="text-sm text-gray-400 leading-relaxed">{{ $report->summary }}</p>
            </div>
            @endif

            {{-- Sections --}}
            @if($report->sections)
            @foreach($report->sections as $section)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-3">{{ $section['heading'] }}</h3>
                <p class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $section['content'] }}</p>
            </div>
            @endforeach
            @endif

            {{-- Clinical Impressions --}}
            @if($report->clinical_impressions)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-3">Clinical Impressions</h3>
                <div class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $report->clinical_impressions }}</div>
            </div>
            @endif

            {{-- Recommendations --}}
            @if($report->recommendations)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-3">Recommendations</h3>
                <div class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $report->recommendations }}</div>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Report Metadata --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Report Details</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">Report Type</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ $rptTypeLabels[$report->report_type] ?? $report->report_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">Status</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ ucfirst($report->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">Generated</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ $report->created_at->format('M j, Y \a\t g:i A') }}</dd>
                    </div>
                    @if($report->signed_by)
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">Signed By</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ $report->signed_by }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">Signed At</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ $report->signed_at->format('M j, Y \a\t g:i A') }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Diagnoses --}}
            @if($report->diagnoses)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Diagnoses (DSM-5)</h3>
                <div class="space-y-3">
                    @foreach($report->diagnoses as $dx)
                    <div class="p-3 bg-dark rounded-lg">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-mono text-brand font-medium">{{ $dx['code'] }}</span>
                            @if($dx['primary'] ?? false)
                            <span class="text-[9px] bg-brand/20 text-brand px-1.5 py-0.5 rounded font-medium">PRIMARY</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400">{{ $dx['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Risk Assessment --}}
            @if($report->risk_level)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Risk Assessment</h3>
                <div class="mb-4">
                    <div class="flex items-center gap-3">
                        <div class="text-3xl font-bold {{ explode(' ', $riskColors[$report->risk_level] ?? '')[0] }}">{{ $report->risk_level }}<span class="text-lg text-gray-600">/5</span></div>
                        <div>
                            <p class="text-sm font-medium {{ explode(' ', $riskColors[$report->risk_level] ?? '')[0] }}">{{ $riskLabels[$report->risk_level] ?? 'Unknown' }}</p>
                            <p class="text-[10px] text-gray-600">Risk Level</p>
                        </div>
                    </div>
                    <div class="mt-3 h-2 bg-dark rounded-full overflow-hidden flex">
                        @for($i = 1; $i <= 5; $i++)
                        <div class="flex-1 {{ $i <= $report->risk_level ? ($report->risk_level <= 2 ? 'bg-emerald-500' : ($report->risk_level <= 3 ? 'bg-amber-500' : 'bg-red-500')) : 'bg-dark-border' }} {{ $i < 5 ? 'mr-0.5' : '' }}"></div>
                        @endfor
                    </div>
                </div>
                @if($report->risk_factors)
                <div>
                    <p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1.5">Risk Factors</p>
                    <p class="text-xs text-gray-400">{{ $report->risk_factors }}</p>
                </div>
                @endif
            </div>
            @endif

            {{-- Linked Session --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Source Session</h3>
                <a href="{{ route('sessions.show', $report->session) }}" class="block p-3 bg-dark rounded-lg hover:bg-dark-hover transition-colors">
                    <p class="text-sm text-white font-medium">{{ $report->session->client_name }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $report->session->session_date->format('M j, Y') }} — {{ $report->session->duration_minutes ?? '?' }} min</p>
                    <p class="text-[10px] text-gray-600 font-mono mt-0.5">{{ $report->session->client_id_code }}</p>
                </a>
            </div>

            {{-- AI Confidence --}}
            @if($report->status !== 'generating')
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">AI Analysis Confidence</h3>
                <div class="space-y-3">
                    @foreach([
                        ['label' => 'Diagnostic Accuracy', 'value' => 92],
                        ['label' => 'Treatment Relevance', 'value' => 88],
                        ['label' => 'Risk Assessment', 'value' => 85],
                        ['label' => 'Documentation Quality', 'value' => 95],
                    ] as $metric)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500">{{ $metric['label'] }}</span>
                            <span class="text-xs text-white font-medium">{{ $metric['value'] }}%</span>
                        </div>
                        <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $metric['value'] >= 90 ? 'bg-clinical-success' : ($metric['value'] >= 80 ? 'bg-clinical' : 'bg-clinical-warm') }}" style="width: {{ $metric['value'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

</x-layout>
