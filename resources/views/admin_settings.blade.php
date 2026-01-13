<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pengaturan Layanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-black text-blue-900 uppercase">Pengaturan Layanan</h1>
            <a href="/ambil-antrian" class="bg-slate-200 px-4 py-2 rounded-xl text-xs font-bold">KEMBALI</a>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-xl mb-6 font-bold shadow-lg animate-bounce">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
    <div class="bg-blue-900 p-4 text-white flex font-bold text-xs uppercase tracking-widest">
        <div class="flex-1">Nama Layanan</div>
        <div class="w-24 text-center">Kode</div>
        <div class="w-32 text-center">Aksi</div>
    </div>

    <div class="p-2">
        @foreach($services as $service)
        <form action="{{ route('layanan.update') }}" method="POST" class="flex items-center gap-4 p-4 border-b border-slate-50 last:border-0">
            @csrf
            <input type="hidden" name="id" value="{{ $service->id }}">
            
            <div class="flex-1">
                <input type="text" name="nama_layanan" value="{{ $service->nama_layanan }}" 
                    class="w-full p-2 bg-slate-50 rounded-lg outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div class="w-24">
                <input type="text" name="kode_huruf" value="{{ $service->kode_huruf }}" 
                    class="w-full p-2 bg-slate-50 rounded-lg text-center font-bold uppercase">
            </div>

            <div class="w-32 text-center">
                <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-blue-800 transition">
                    SIMPAN
                </button>
            </div>
        </form>
        @endforeach
    </div>
</div>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>