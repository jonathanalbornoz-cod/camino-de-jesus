@extends('layouts.asana')

@section('content')
<div class="max-w-5xl mx-auto px-8 py-12">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Briefs Recibidos</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Briefs enviados por clientes desde el formulario público, sin necesidad de proyecto previo.</p>
    </div>

    <div x-data="{ linkCopied: false }" class="mb-8 p-5 rounded-2xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5">
        <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Link para que tus clientes envíen su brief</label>
        <div class="flex items-center gap-2 mt-2">
            <input type="text" readonly value="{{ url('/enviar-brief') }}"
                   class="flex-1 bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl px-4 py-2.5 text-sm text-gray-900 dark:text-white outline-none">
            <button type="button"
                    @click="navigator.clipboard.writeText('{{ url('/enviar-brief') }}'); linkCopied = true; setTimeout(() => linkCopied = false, 2000)"
                    class="shrink-0 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500/10 border border-orange-500/20 text-orange-500 text-[10px] font-bold uppercase tracking-widest hover:bg-orange-500/20 transition-colors">
                <i class="fas" :class="linkCopied ? 'fa-check' : 'fa-link'"></i>
                <span x-text="linkCopied ? '¡Copiado!' : 'Copiar enlace'"></span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-600 dark:text-green-400 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-3">
        @forelse ($submissions as $submission)
            <a href="{{ route('brief-submissions.show', $submission) }}"
               class="flex items-center justify-between gap-4 p-5 rounded-2xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5 hover:border-orange-500/40 transition-all">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        @if ($submission->status === 'pendiente')
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-orange-500/15 text-orange-500">Nuevo</span>
                        @elseif ($submission->status === 'revisado')
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-blue-500/15 text-blue-500">Revisado</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-gray-500/15 text-gray-500">Archivado</span>
                        @endif
                        <span class="font-semibold text-gray-900 dark:text-white truncate">{{ $submission->client_name }}</span>
                        @if ($submission->company_name)
                            <span class="text-gray-500 dark:text-gray-400 text-sm truncate">— {{ $submission->company_name }}</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 truncate">{{ $submission->message ?: (collect($submission->answers ?? [])->first(fn($a) => is_string($a) && trim($a) !== '') ?: 'Brief detallado (ver respuestas completas)') }}</p>
                    <div class="flex items-center gap-3 mt-2 text-[11px] text-gray-400">
                        <span><i class="fas fa-envelope mr-1"></i>{{ $submission->email }}</span>
                        @if ($submission->attachments_count > 0)
                            <span><i class="fas fa-paperclip mr-1"></i>{{ $submission->attachments_count }} archivo(s)</span>
                        @endif
                        <span>{{ $submission->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-400 shrink-0"></i>
            </a>
        @empty
            <div class="py-20 text-center border border-dashed border-gray-200 dark:border-white/10 rounded-2xl">
                <i class="fas fa-inbox text-3xl text-gray-300 dark:text-gray-700 mb-3"></i>
                <p class="text-sm text-gray-500 dark:text-gray-400">Todavía no has recibido ningún brief por este medio.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $submissions->links() }}
    </div>
</div>
@endsection
