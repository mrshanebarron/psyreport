<x-layout title="Session — {{ $session->client_name }}">

    @php
        $typeLabels = ['initial_eval' => 'Initial Evaluation', 'follow_up' => 'Follow-Up', 'crisis' => 'Crisis', 'court_ordered' => 'Court-Ordered'];
        $typeBadges = ['initial_eval' => 'bg-brand/20 text-brand', 'follow_up' => 'bg-blue-900/30 text-blue-400', 'crisis' => 'bg-red-900/30 text-red-400', 'court_ordered' => 'bg-amber-900/30 text-amber-400'];
        $statusStyles = ['draft' => 'bg-gray-800 text-gray-400', 'processing' => 'bg-blue-900/30 text-blue-400', 'completed' => 'bg-emerald-900/30 text-emerald-400', 'reviewed' => 'bg-brand/20 text-brand'];
    @endphp

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('sessions') }}" class="hover:text-gray-300 transition-colors">Sessions</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">{{ $session->client_name }}</span>
    </div>

    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h1 class="text-2xl font-bold text-white">{{ $session->client_name }}</h1>
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $typeBadges[$session->session_type] ?? '' }}">{{ $typeLabels[$session->session_type] ?? $session->session_type }}</span>
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$session->status] ?? '' }}">{{ ucfirst($session->status) }}</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <span>{{ $session->session_date->format('F j, Y') }}</span>
                @if($session->duration_minutes)
                <span>{{ $session->duration_minutes }} minutes</span>
                @endif
                <span class="font-mono text-gray-600">{{ $session->client_id_code ?? '—' }}</span>
                <span>{{ $session->clinician }}</span>
            </div>
        </div>
        @if($session->status === 'completed' && $session->transcript)
        <button class="bg-brand text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-brand-light transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Generate Report
        </button>
        @endif
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Transcript --}}
            @if($session->transcript)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                    Session Transcript
                </h3>
                <div class="bg-dark rounded-lg p-4 max-h-[500px] overflow-y-auto scrollbar-thin space-y-4">
                    @foreach(explode("\n\n", $session->transcript) as $paragraph)
                    @php
                        $isClient = str_starts_with(trim($paragraph), 'Client:');
                        $isClinician = str_starts_with(trim($paragraph), 'Clinician:');
                    @endphp
                    <div class="flex gap-3">
                        @if($isClinician)
                        <div class="flex-shrink-0 w-7 h-7 bg-brand/20 rounded-full flex items-center justify-center mt-0.5">
                            <span class="text-[9px] text-brand font-semibold">SM</span>
                        </div>
                        @elseif($isClient)
                        <div class="flex-shrink-0 w-7 h-7 bg-gray-700 rounded-full flex items-center justify-center mt-0.5">
                            <span class="text-[9px] text-gray-300 font-semibold">CL</span>
                        </div>
                        @endif
                        <div class="flex-1">
                            @if($isClinician)
                            <p class="text-[10px] text-brand mb-1 font-medium">Dr. Mitchell</p>
                            <p class="text-sm text-gray-300 leading-relaxed">{{ Str::after(trim($paragraph), 'Clinician: ') }}</p>
                            @elseif($isClient)
                            <p class="text-[10px] text-gray-500 mb-1 font-medium">Client</p>
                            <p class="text-sm text-gray-400 leading-relaxed">{{ Str::after(trim($paragraph), 'Client: ') }}</p>
                            @else
                            <p class="text-sm text-gray-500 italic leading-relaxed">{{ trim($paragraph) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-dark-card rounded-xl border border-dark-border p-12 text-center">
                <svg class="w-12 h-12 text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                <p class="text-sm text-gray-500">No transcript uploaded yet</p>
                <p class="text-xs text-gray-600 mt-1">Upload an audio recording or paste a transcript to generate a report</p>
                <button class="mt-4 bg-brand/20 text-brand text-xs font-medium px-4 py-2 rounded-lg hover:bg-brand/30 transition-colors">Upload Recording</button>
            </div>
            @endif

            {{-- Clinical Notes --}}
            @if($session->notes)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-3">Clinical Notes</h3>
                <p class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $session->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Session Info --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Session Details</h3>
                <dl class="space-y-3">
                    @foreach([
                        'Client ID' => $session->client_id_code ?? '—',
                        'Session Date' => $session->session_date->format('F j, Y'),
                        'Duration' => $session->duration_minutes ? $session->duration_minutes . ' minutes' : '—',
                        'Type' => $typeLabels[$session->session_type] ?? $session->session_type,
                        'Clinician' => $session->clinician,
                        'Status' => ucfirst($session->status),
                    ] as $label => $value)
                    <div>
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">{{ $label }}</dt>
                        <dd class="text-sm text-gray-300 mt-0.5">{{ $value }}</dd>
                    </div>
                    @endforeach
                </dl>
            </div>

            {{-- Reports --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Associated Reports</h3>
                @if($session->reports->count() > 0)
                <div class="space-y-3">
                    @php
                        $rptStatusStyles = [
                            'generating' => 'bg-blue-900/30 text-blue-400',
                            'draft' => 'bg-amber-900/30 text-amber-400',
                            'finalized' => 'bg-emerald-900/30 text-emerald-400',
                            'signed' => 'bg-brand/20 text-brand',
                        ];
                    @endphp
                    @foreach($session->reports as $report)
                    <a href="{{ route('reports.show', $report) }}" class="block p-3 bg-dark rounded-lg hover:bg-dark-hover transition-colors">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs text-white font-medium">{{ Str::title(str_replace('_', ' ', $report->report_type)) }}</p>
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $rptStatusStyles[$report->status] ?? '' }}">{{ ucfirst($report->status) }}</span>
                        </div>
                        <p class="text-[10px] text-gray-600">{{ $report->created_at->format('M j, Y') }}</p>
                    </a>
                    @endforeach
                </div>
                @else
                <p class="text-xs text-gray-600">No reports generated yet</p>
                @endif
            </div>
        </div>
    </div>

</x-layout>
