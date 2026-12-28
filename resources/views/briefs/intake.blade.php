<!DOCTYPE html>
<html lang="es" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Enviar Brief — {{ config('app.name', 'Limbani') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <canvas id="constellationCanvas" class="fixed top-0 left-0 w-full h-full -z-10 bg-[#0f1012]"></canvas>

        <div class="min-h-screen flex flex-col items-center py-10 px-4 relative z-10">
            <a href="{{ route('login') }}" class="flex items-center gap-3 mb-6">
                <img src="{{ asset('logo.png') }}" alt="Limbani" class="w-14 h-14 rounded-2xl shadow-lg">
                <h1 class="text-4xl sm:text-5xl font-black text-white uppercase tracking-tighter">Limbani<span class="text-orange-500">.</span></h1>
            </a>

            <div class="w-full max-w-2xl">
                <div class="w-full px-6 py-8 sm:px-10 sm:py-10 bg-white/5 backdrop-blur-md border border-white/10 shadow-2xl overflow-hidden rounded-3xl">
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-white">Cuéntanos sobre tu proyecto</h2>
                        <p class="text-sm text-gray-400 mt-1">Completa este formulario y adjunta los archivos o imágenes de referencia que necesites. Nuestro equipo lo revisa y se pone en contacto contigo.</p>
                    </div>

                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('brief-submissions.public.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="client_name" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Nombre completo *</label>
                                <input id="client_name" type="text" name="client_name" value="{{ old('client_name') }}" required
                                       class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none @error('client_name') border-red-500 @enderror">
                                @error('client_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="company_name" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Empresa / Marca</label>
                                <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                                       class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none @error('company_name') border-red-500 @enderror">
                                @error('company_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Correo electrónico *</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none @error('email') border-red-500 @enderror">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="phone" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Teléfono</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                                       class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none @error('phone') border-red-500 @enderror">
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2 sm:col-span-2">
                                <label for="project_id" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">¿Para cuál proyecto es este brief?</label>
                                <select id="project_id" name="project_id"
                                        class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none @error('project_id') border-red-500 @enderror">
                                    <option value="">-- No sé / soy cliente nuevo --</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ (string) old('project_id') === (string) $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                @error('project_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="space-y-6 pt-2 border-t border-white/10">
                            <p class="text-xs text-gray-400 pt-6">Cuéntanos sobre el mes que viene para tu marca. Entre más detalle nos compartas, mejor podremos planificar el contenido y la estrategia contigo.</p>

                            @foreach(\App\Models\Brief::sections() as $section)
                                <div class="bg-black/20 border border-white/10 rounded-2xl p-5 space-y-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-orange-500/10 text-orange-500 flex items-center justify-center text-xs">
                                            <i class="{{ $section['icon'] }}"></i>
                                        </div>
                                        <h3 class="text-sm font-bold text-white">{{ $section['title'] }}</h3>
                                    </div>

                                    @foreach($section['qs'] as $key => $label)
                                        <div class="space-y-2">
                                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">{{ $label }}</label>

                                            @if($key === 'q3')
                                                <select name="answers[q3]" class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none">
                                                    <option value="">-- Selecciona --</option>
                                                    <option value="leads" {{ old('answers.q3') == 'leads' ? 'selected' : '' }}>Generar más clientes potenciales</option>
                                                    <option value="ventas" {{ old('answers.q3') == 'ventas' ? 'selected' : '' }}>Aumentar ventas</option>
                                                    <option value="branding" {{ old('answers.q3') == 'branding' ? 'selected' : '' }}>Posicionar marca</option>
                                                    <option value="lanzamiento" {{ old('answers.q3') == 'lanzamiento' ? 'selected' : '' }}>Lanzar producto</option>
                                                    <option value="comunidad" {{ old('answers.q3') == 'comunidad' ? 'selected' : '' }}>Fortalecer comunidad</option>
                                                </select>

                                            @elseif($key === 'q11')
                                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                                    @foreach([
                                                        ['id' => 'edu', 'label' => 'Educativo'],
                                                        ['id' => 'promo', 'label' => 'Promocional'],
                                                        ['id' => 'testi', 'label' => 'Testimonios'],
                                                        ['id' => 'bts', 'label' => 'Detrás de Escena'],
                                                        ['id' => 'demo', 'label' => 'Demostración'],
                                                    ] as $type)
                                                        <label class="flex items-center gap-2 p-3 rounded-xl border border-white/10 text-xs text-gray-300 cursor-pointer hover:border-orange-500/50">
                                                            <input type="checkbox" name="answers[q11][]" value="{{ $type['id'] }}" class="rounded text-orange-500 focus:ring-orange-500 bg-transparent">
                                                            {{ $type['label'] }}
                                                        </label>
                                                    @endforeach
                                                </div>

                                            @elseif($key === 'q14')
                                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                                    @foreach(['Fotografías', 'Videos', 'Testimonios', 'Otro'] as $recurso)
                                                        <label class="flex items-center gap-2 p-3 rounded-xl border border-white/10 text-xs text-gray-300 cursor-pointer hover:border-orange-500/50">
                                                            <input type="checkbox" name="answers[q14][]" value="{{ $recurso }}" class="rounded text-orange-500 focus:ring-orange-500 bg-transparent">
                                                            {{ $recurso }}
                                                        </label>
                                                    @endforeach
                                                </div>

                                            @elseif($key === 'q16')
                                                <div class="flex gap-3">
                                                    <label class="flex-1 flex items-center justify-center gap-2 p-3 rounded-xl border border-white/10 text-sm font-bold text-gray-300 cursor-pointer has-[:checked]:bg-orange-500 has-[:checked]:border-orange-500 has-[:checked]:text-white">
                                                        <input type="radio" name="answers[q16]" value="si" class="hidden"> SÍ
                                                    </label>
                                                    <label class="flex-1 flex items-center justify-center gap-2 p-3 rounded-xl border border-white/10 text-sm font-bold text-gray-300 cursor-pointer has-[:checked]:bg-gray-700 has-[:checked]:border-gray-700 has-[:checked]:text-white">
                                                        <input type="radio" name="answers[q16]" value="no" class="hidden"> NO
                                                    </label>
                                                </div>

                                            @elseif($key === 'q17')
                                                <input type="number" step="0.01" name="answers[q17]" value="{{ old('answers.q17') }}" placeholder="0.00"
                                                       class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none">

                                            @else
                                                <textarea name="answers[{{ $key }}]" rows="3"
                                                          class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none resize-none">{{ old("answers.$key") }}</textarea>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Archivos e imágenes de referencia</label>
                            <label for="attachments" class="flex flex-col items-center justify-center gap-2 border border-dashed border-gray-300 dark:border-white/15 rounded-xl p-8 cursor-pointer hover:border-orange-500/50 transition-colors text-center">
                                <i class="fas fa-cloud-upload-alt text-2xl text-gray-400"></i>
                                <span class="text-xs text-gray-400">Haz clic para elegir archivos (fotos, PDF, Word, Excel) — máx. 10 archivos, 10MB c/u</span>
                                <input id="attachments" type="file" name="attachments[]" multiple
                                       accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx"
                                       class="hidden" onchange="document.getElementById('fileList').textContent = this.files.length ? Array.from(this.files).map(f => f.name).join(', ') : '';">
                            </label>
                            <p id="fileList" class="text-xs text-gray-400 px-1"></p>
                            @error('attachments') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            @error('attachments.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="py-3 px-8 rounded-xl bg-orange-600 text-white font-bold text-xs uppercase tracking-[0.2em] hover:bg-orange-700 transition-all shadow-lg shadow-orange-900/20">
                                Enviar Brief
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const canvas = document.getElementById('constellationCanvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const particleCount = 60;
            const connectionDistance = 150;
            const mouseDistance = 200;
            let mouse = { x: null, y: null };

            window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; });
            window.addEventListener('resize', resize);

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.5;
                    this.vy = (Math.random() - 0.5) * 0.5;
                    this.size = Math.random() * 2 + 1;
                    this.opacity = Math.random() * 0.6 + 0.1;
                }
                update() {
                    this.x += this.vx;
                    this.y += this.vy;
                    if (this.x < 0 || this.x > width) this.vx *= -1;
                    if (this.y < 0 || this.y > height) this.vy *= -1;
                }
                draw() {
                    ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            function init() {
                resize();
                for (let i = 0; i < particleCount; i++) particles.push(new Particle());
                animate();
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);
                particles.forEach((p, index) => {
                    p.update();
                    p.draw();
                    let dx = mouse.x - p.x, dy = mouse.y - p.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < mouseDistance) {
                        ctx.strokeStyle = `rgba(249, 115, 22, ${1 - distance / mouseDistance})`;
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                    for (let j = index + 1; j < particles.length; j++) {
                        let p2 = particles[j];
                        let dx2 = p.x - p2.x, dy2 = p.y - p2.y;
                        let dist2 = Math.sqrt(dx2 * dx2 + dy2 * dy2);
                        if (dist2 < connectionDistance) {
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.1 * (1 - dist2 / connectionDistance)})`;
                            ctx.lineWidth = 0.5;
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.stroke();
                        }
                    }
                });
                requestAnimationFrame(animate);
            }

            init();
        </script>
    </body>
</html>
