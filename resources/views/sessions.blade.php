<x-layout title="Sessions">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Sessions</h1>
            <p class="text-sm text-gray-500 mt-1">Clinical session records and transcripts</p>
        </div>
        <a href="{{ route('sessions.new') }}" class="bg-brand text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-brand-light transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Session
        </a>
    </div>

    <div x-data="{ typeFilter: 'all', statusFilter: 'all' }" class="space-y-4">
        <div class="flex gap-3">
            <select x-model="typeFilter" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-brand outline-none">
                <option value="all">All Types</option>
                <option value="initial_eval">Initial Evaluation</option>
                <option value="follow_up">Follow-Up</option>
                <option value="crisis">Crisis</option>
                <option value="court_ordered">Court-Ordered</option>
            </select>
            <select x-model="statusFilter" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-brand outline-none">
                <option value="all">All Statuses</option>
                <option value="draft">Draft</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="reviewed">Reviewed</option>
            </select>
        </div>

        <div class="space-y-3">
            @php
                $typeLabels = ['initial_eval' => 'Initial Eval', 'follow_up' => 'Follow-Up', 'crisis' => 'Crisis', 'court_ordered' => 'Court-Ordered'];
                $typeBadges = ['initial_eval' => 'bg-brand/20 text-brand', 'follow_up' => 'bg-blue-900/30 text-blue-400', 'crisis' => 'bg-red-900/30 text-red-400', 'court_ordered' => 'bg-amber-900/30 text-amber-400'];
                $statusStyles = ['draft' => 'bg-gray-800 text-gray-400', 'processing' => 'bg-blue-900/30 text-blue-400', 'completed' => 'bg-emerald-900/30 text-emerald-400', 'reviewed' => 'bg-brand/20 text-brand'];
            @endphp
            @foreach($sessions as $session)
            <a
                href="{{ route('sessions.show', $session) }}"
                x-show="(typeFilter === 'all' || typeFilter === '{{ $session->session_type }}') && (statusFilter === 'all' || statusFilter === '{{ $session->status }}')"
                class="block bg-dark-card rounded-xl border border-dark-border p-5 hover:border-dark-border hover:bg-dark-hover transition-colors"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-white font-medium">{{ $session->client_name }}</h3>
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $typeBadges[$session->session_type] ?? '' }}">{{ $typeLabels[$session->session_type] ?? $session->session_type }}</span>
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$session->status] ?? '' }}">{{ ucfirst($session->status) }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span>{{ $session->session_date->format('M j, Y') }}</span>
                            @if($session->duration_minutes)
                            <span>{{ $session->duration_minutes }} min</span>
                            @endif
                            <span class="font-mono text-gray-600">{{ $session->client_id_code ?? '—' }}</span>
                        </div>
                        @if($session->notes)
                        <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ Str::limit($session->notes, 150) }}</p>
                        @endif
                    </div>
                    <div class="flex-shrink-0 text-right">
                        @if($session->reports->count() > 0)
                        <p class="text-xs text-gray-400">{{ $session->reports->count() }} {{ Str::plural('report', $session->reports->count()) }}</p>
                        @foreach($session->reports as $rpt)
                        <p class="text-[10px] text-gray-600 mt-0.5">{{ Str::title(str_replace('_', ' ', $rpt->report_type)) }}</p>
                        @endforeach
                        @else
                        <p class="text-xs text-gray-600">No reports</p>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

</x-layout>
