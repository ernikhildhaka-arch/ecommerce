<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Abhinandan — Account Access</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Fonts & Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300..900;1,9..144,300..900&display=swap" rel="stylesheet">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: {
                DEFAULT: '#1e4d2b',
                dark: '#132418',
                light: '#edf7f0',
              },
              accent: {
                DEFAULT: '#d4af37',
                hover: '#bda030',
                pale: '#fdf6e3',
              },
              cream: '#faf8f4',
            },
            fontFamily: {
              sans: ['DM Sans', 'sans-serif'],
              serif: ['Fraunces', 'serif'],
            }
          }
        }
      }
    </script>
</head>

<body class="bg-cream font-sans text-gray-800 min-h-screen flex items-center justify-center p-4 md:p-8">

<div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-4xl grid md:grid-cols-2 min-h-[500px]">
    
    {{-- Left Side Brand Banner --}}
    <div class="bg-gradient-to-br from-primary-dark via-primary to-[#23432d] p-10 flex flex-col justify-between text-white relative overflow-hidden">
        {{-- Background Glow --}}
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_20%,rgba(212,175,55,0.12)_0%,transparent_50%)] pointer-events-none"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-8">
                <span class="text-2xl">🌿</span>
                <span class="font-serif font-bold text-xl tracking-tight">FreshCart</span>
            </div>
            
            <div class="mt-12">
                <span class="text-xs uppercase tracking-widest text-accent font-semibold">100% Pure &amp; Organic</span>
                <h2 class="font-serif text-3xl font-bold mt-2 mb-4 leading-tight">Ghar Ki Shuddhata, <br><span class="text-accent italic">Our Promise of Trust</span></h2>
                <p class="text-gray-300 text-sm leading-relaxed max-w-sm">Premium CTC Tea, Hand-Ground Masalas, and Cold Pressed Oils — sourced with love and delivered fresh to your kitchen.</p>
            </div>
        </div>

        <div class="relative z-10 mt-12 border-t border-white/10 pt-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-lg">🛡️</div>
                <div>
                    <h4 class="text-xs font-semibold text-accent uppercase tracking-wider">Quality Verified</h4>
                    <p class="text-gray-400 text-xs mt-0.5">Sustainably sourced, zero chemical additives.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Side Form Area --}}
    <div class="p-8 md:p-12 flex flex-col justify-center">
        <div class="w-full max-w-md mx-auto">
            {{ $slot }}
        </div>
    </div>

</div>

</body>
</html>