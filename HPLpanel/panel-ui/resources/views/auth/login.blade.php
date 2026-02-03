<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoostonCP - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .neon-glow {
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.2);
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0B1120',
                            panel: '#151e32',
                            card: '#1e293b',
                        },
                        brand: {
                            cyan: '#06b6d4',
                            blue: '#3b82f6',
                            green: '#10b981',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark-bg text-gray-300 h-screen flex items-center justify-center overflow-hidden relative">
    
    <!-- Background Effects -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-brand-cyan/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="w-full max-w-md z-10 p-4">
        <div class="glass rounded-2xl p-8 shadow-2xl neon-glow border border-white/10 relative overflow-hidden">
            <!-- Top Glow Line -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-cyan via-brand-blue to-brand-cyan"></div>

            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/5 border border-white/10 mb-6 shadow-[0_0_15px_rgba(6,182,212,0.3)]">
                    <i class="fas fa-cube text-3xl text-brand-cyan"></i>
                </div>
                <h1 class="text-3xl font-bold text-white tracking-wider mb-2">BOOSTON<span class="text-brand-cyan">CP</span></h1>
                <p class="text-gray-400 text-sm tracking-wide uppercase">Neural Server Interface</p>
            </div>
            
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Access ID</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-gray-500"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full bg-dark-bg/50 text-white rounded-lg py-3 pl-11 pr-4 border border-white/10 focus:outline-none focus:border-brand-cyan/50 focus:ring-1 focus:ring-brand-cyan/50 transition-all placeholder-gray-600"
                            placeholder="admin@example.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Passcode</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-gray-500"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" required 
                            class="w-full bg-dark-bg/50 text-white rounded-lg py-3 pl-11 pr-4 border border-white/10 focus:outline-none focus:border-brand-cyan/50 focus:ring-1 focus:ring-brand-cyan/50 transition-all placeholder-gray-600"
                            placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-brand-cyan to-brand-blue hover:from-brand-cyan/90 hover:to-brand-blue/90 text-white font-bold py-3.5 px-4 rounded-lg shadow-[0_0_20px_rgba(6,182,212,0.3)] transform transition hover:-translate-y-0.5 active:scale-95 uppercase tracking-wider text-sm">
                    Initialize Session
                </button>
            </form>
            
            <div class="mt-8 text-center">
                <p class="text-gray-600 text-xs">System v2.0.4 | Secure Connection Established</p>
            </div>
        </div>
    </div>
</body>
</html>
