<!DOCTYPE html>
<html lang="id"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kasir Lunar</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class', 
            theme: { 
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        },
                        slate: {
                            850: '#1e293b', 
                            900: '#0f172a', 
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f1f5f9;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-size: 100% 100vh;
            background-repeat: no-repeat;
            color: #1e293b;
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 1.25rem;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            border-color: rgba(99, 102, 241, 0.3);
        }

        .icon-box {
            width: 4rem;
            height: 4rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .card-desc {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Animation */
        @keyframes fadeIn {
             from { opacity: 0; transform: translateY(20px); }
             to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="flex items-center justify-center p-6">

    <div class="container max-w-5xl mx-auto">
        
        <div class="text-center mb-16 animate-in">
            <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight mb-4 drop-shadow-sm">
                Kasir<span class="text-indigo-400">Lunar</span>
            </h1>
            <p class="text-indigo-100 text-lg md:text-xl font-medium max-w-2xl mx-auto opacity-90">
                Sistem Manajemen Penjualan Terintegrasi
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            
            <!-- Menu: Daftar Barang -->
            <a href="barang.php" class="block group animate-in" style="animation-delay: 0.1s">
                <div class="glass-card p-8 h-full flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="icon-box bg-indigo-100 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white group-hover:scale-110 shadow-sm relative z-10">
                        <i class="fas fa-boxes"></i>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="card-title group-hover:text-indigo-600 transition-colors">Daftar Barang</h3>
                        <p class="card-desc">Kelola inventori, stok, dan harga produk</p>
                    </div>
                </div>
            </a>

            <!-- Menu: Kasir (Highlight) -->
            <a href="kasir.php" class="block group animate-in" style="animation-delay: 0.2s">
                <div class="glass-card p-8 h-full flex flex-col items-center text-center relative overflow-hidden border-indigo-200 ring-4 ring-indigo-500/10">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-white opacity-50"></div>
                    
                    <div class="icon-box bg-indigo-600 text-white group-hover:bg-slate-900 group-hover:scale-110 shadow-lg shadow-indigo-200 relative z-10">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="card-title text-indigo-900">Kasir Utama</h3>
                        <p class="card-desc text-indigo-900/70">Mode transaksi pembelian dan pembayaran</p>
                    </div>
                </div>
            </a>

            <!-- Menu: Alamat -->
            <a href="alamat.php" class="block group animate-in" style="animation-delay: 0.3s">
                <div class="glass-card p-8 h-full flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="icon-box bg-emerald-100 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110 shadow-sm relative z-10">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="card-title group-hover:text-emerald-700 transition-colors">Label Alamat</h3>
                        <p class="card-desc">Generator label pengiriman otomatis</p>
                    </div>
                </div>
            </a>

        </div>

        <div class="mt-16 text-center animate-in" style="animation-delay: 0.5s">
            <p class="text-slate-400 text-sm font-medium">
                &copy; <?= date('Y') ?> Lunar Kasir. Built with <i class="fas fa-heart text-rose-500 mx-1"></i> for efficiency.
            </p>
        </div>

    </div>

</body>
</html>