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
                <!-- Pestañas -->
                <div class="flex gap-2 mb-4 bg-white/5 border border-white/10 rounded-2xl p-1.5">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-colors">
                        Iniciar Sesión
                    </a>
                    <span class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest bg-orange-600 text-white shadow-lg shadow-orange-900/20">
                        Enviar tu Brief
                    </span>
                </div>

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
                        </div>

                        <div class="space-y-2">
                            <label for="message" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Cuéntanos tu brief *</label>
                            <textarea id="message" name="message" rows="6" required
                                      placeholder="Objetivo, tipo de contenido, fechas importantes, referencias, lo que necesitemos saber para empezar..."
                                      class="w-full bg-gray-50 dark:bg-[#111] border border-gray-200 dark:border-white/10 rounded-xl p-4 text-sm text-gray-900 dark:text-white focus:ring-1 focus:ring-orange-500 outline-none resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
