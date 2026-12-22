@extends('layouts.asana')

@section('content')
<div class="max-w-3xl mx-auto px-8 py-12">
    <a href="{{ route('brief-submissions.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gray-500 hover:text-orange-500 uppercase tracking-widest mb-6">
        <i class="fas fa-arrow-left"></i> Briefs Recibidos
    </a>

    <div class="bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-2xl p-8">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $submission->client_name }}</h1>
                @if ($submission->company_name)
                    <p class="text-gray-500 dark:text-gray-400">{{ $submission->company_name }}</p>
                @endif
            </div>

            @if ($submission->status !== 'archivado')
                <form method="POST" action="{{ route('brief-submissions.archive', $submission) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 text-xs font-bold uppercase tracking-widest text-gray-500 hover:border-red-500/50 hover:text-red-500 transition-colors">
                        <i class="fas fa-box-archive mr-1"></i> Archivar
                    </button>
                </form>
            @else
                <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-gray-500/15 text-gray-500">Archivado</span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8 text-sm">
            <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                <i class="fas fa-envelope text-gray-400 w-4"></i>
                <a href="mailto:{{ $submission->email }}" class="hover:text-orange-500">{{ $submission->email }}</a>
            </div>
            @if ($submission->phone)
                <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                    <i class="fas fa-phone text-gray-400 w-4"></i>
                    <span>{{ $submission->phone }}</span>
                </div>
            @endif
            <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                <i class="fas fa-clock text-gray-400 w-4"></i>
                <span>{{ $submission->created_at->format('d M Y, h:i A') }}</span>
            </div>
            @if ($submission->reviewedBy)
                <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                    <i class="fas fa-user-check text-gray-400 w-4"></i>
                    <span>Revisado por {{ $submission->reviewedBy->name }}</span>
                </div>
            @endif
        </div>

        @if ($submission->answers)
            <div class="mb-8 space-y-6">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest">Brief</h3>
                @foreach (\App\Models\Brief::sections() as $section)
                    @php
                        $hasContent = collect($section['qs'])->keys()->contains(fn($key) => !empty($submission->answers[$key] ?? null));
                    @endphp
                    @if ($hasContent)
                        <div>
                            <h4 class="text-[11px] font-black text-orange-500 uppercase tracking-widest mb-3">{{ $section['title'] }}</h4>
                            <div class="space-y-3">
                                @foreach ($section['qs'] as $key => $label)
                                    @php $answer = $submission->answers[$key] ?? null; @endphp
                                    @if (!empty($answer))
                                        <div>
                                            <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">{{ $label }}</p>
                                            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ is_array($answer) ? implode(', ', $answer) : $answer }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @elseif ($submission->message)
            <div class="mb-8">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Brief</h3>
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $submission->message }}</p>
            </div>
        @endif

        @if ($submission->attachments->count() > 0)
            <div>
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Archivos adjuntos</h3>
                <div class="flex flex-wrap gap-4">
                    @foreach ($submission->attachments as $file)
                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                           class="group relative w-28 h-28 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 overflow-hidden shadow-sm flex flex-col items-center justify-center">
                            @if ($file->file_type === 'image')
                                <img src="{{ asset('storage/' . $file->file_path) }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-file-alt text-2xl text-orange-500 mb-1"></i>
                                <span class="text-[9px] text-gray-400 truncate w-full text-center px-1">{{ $file->file_name }}</span>
                            @endif
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <i class="fas fa-external-link-alt text-white text-sm"></i>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
