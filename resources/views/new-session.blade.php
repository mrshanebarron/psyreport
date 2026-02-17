<x-layout title="New Session">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('sessions') }}" class="hover:text-gray-300 transition-colors">Sessions</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">New Session</span>
    </div>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">New Session</h1>
        <p class="text-sm text-gray-500 mt-1">Create a new clinical session record</p>
    </div>

    <div class="max-w-2xl">
        <form class="space-y-6">

            <div class="bg-dark-card rounded-xl border border-dark-border p-6 space-y-5">
                <h3 class="text-sm font-semibold text-white">Client Information</h3>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Client Name</label>
                        <input type="text" placeholder="First M. Last" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-brand outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Client ID Code</label>
                        <input type="text" placeholder="e.g., JRW-2026-0041" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono placeholder-gray-600 focus:border-brand outline-none">
                    </div>
                </div>
            </div>

            <div class="bg-dark-card rounded-xl border border-dark-border p-6 space-y-5">
                <h3 class="text-sm font-semibold text-white">Session Details</h3>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Session Date</label>
                        <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white focus:border-brand outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Duration (minutes)</label>
                        <input type="number" value="50" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white focus:border-brand outline-none">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Session Type</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-brand outline-none">
                            <option value="initial_eval">Initial Evaluation</option>
                            <option value="follow_up">Follow-Up</option>
                            <option value="crisis">Crisis</option>
                            <option value="court_ordered">Court-Ordered</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Clinician</label>
                        <input type="text" value="Dr. Sarah Mitchell" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white focus:border-brand outline-none">
                    </div>
                </div>
            </div>

            <div class="bg-dark-card rounded-xl border border-dark-border p-6 space-y-5">
                <h3 class="text-sm font-semibold text-white">Transcript</h3>
                <p class="text-xs text-gray-500 -mt-2">Upload an audio recording for AI transcription, or paste a text transcript directly</p>

                <div class="border-2 border-dashed border-dark-border rounded-xl p-8 text-center hover:border-brand/40 transition-colors cursor-pointer">
                    <svg class="w-10 h-10 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-sm text-gray-400">Drop audio file here or click to upload</p>
                    <p class="text-[10px] text-gray-600 mt-1">Supports MP3, WAV, M4A, FLAC — up to 2 hours</p>
                </div>

                <div class="relative">
                    <div class="absolute inset-x-0 top-0 flex items-center justify-center -mt-3">
                        <span class="bg-dark-card px-3 text-[10px] text-gray-600 uppercase tracking-widest">Or paste transcript</span>
                    </div>
                    <textarea rows="8" placeholder="Clinician: ...\n\nClient: ..." class="w-full px-4 py-4 bg-dark border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-brand outline-none mt-3 font-mono"></textarea>
                </div>
            </div>

            <div class="bg-dark-card rounded-xl border border-dark-border p-6 space-y-5">
                <h3 class="text-sm font-semibold text-white">Clinical Notes</h3>
                <textarea rows="4" placeholder="Initial observations, key themes, follow-up items..." class="w-full px-4 py-3 bg-dark border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-brand outline-none"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button" class="bg-brand text-white text-sm font-medium px-6 py-3 rounded-lg hover:bg-brand-light transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Save & Generate Report
                </button>
                <button type="button" class="bg-dark-card border border-dark-border text-gray-400 text-sm font-medium px-6 py-3 rounded-lg hover:text-white hover:border-gray-600 transition-colors">Save as Draft</button>
            </div>
        </form>
    </div>

</x-layout>
