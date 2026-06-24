<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Get unique conversations (exclude bot messages from conversation list)
        $conversations = Chat::where(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
        })
            ->whereNull('is_bot')
            ->latest()
            ->get()
            ->groupBy(function ($chat) use ($userId) {
                return $chat->sender_id === $userId ? $chat->receiver_id : $chat->sender_id;
            })
            ->map(function ($messages) {
                return $messages->first();
            });

        $selectedUser = null;
        $messages = collect();

        if (request()->filled('user')) {
            $selectedUser = User::findOrFail(request('user'));
            $messages = Chat::where(function ($q) use ($userId, $selectedUser) {
                $q->where('sender_id', $userId)->where('receiver_id', $selectedUser->id);
            })->orWhere(function ($q) use ($userId, $selectedUser) {
                $q->where('sender_id', $selectedUser->id)->where('receiver_id', $userId);
            })->orderBy('created_at')->get();

            // Mark as read
            Chat::where('sender_id', $selectedUser->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('pages.chat.index', compact('conversations', 'selectedUser', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'product_id' => 'nullable|exists:products,id',
        ]);

        Chat::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'product_id' => $request->product_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Pesan terkirim!');
    }

    /**
     * Chat Bot — AI Assistant page
     */
    public function bot()
    {
        $userId = auth()->id();

        $messages = Chat::where(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('is_bot', true)
                ->orWhere('receiver_id', $userId)->where('is_bot', true);
        })->orderBy('created_at')->limit(50)->get();

        return view('pages.chat.bot', compact('messages'));
    }

    /**
     * Chat Bot — process message and generate response
     */
    public function botStore(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userId = auth()->id();
        $userMessage = $request->message;

        // Save user message
        Chat::create([
            'sender_id' => $userId,
            'receiver_id' => $userId, // self-reference for bot chat
            'message' => $userMessage,
            'is_bot' => true,
            'is_read' => true,
        ]);

        // Generate bot response
        $botResponse = $this->generateBotResponse($userMessage, $userId);

        // Save bot response
        Chat::create([
            'sender_id' => $userId, // bot uses same user_id
            'receiver_id' => $userId,
            'message' => $botResponse,
            'is_bot' => true,
            'is_read' => true,
        ]);

        return response()->json([
            'response' => $botResponse,
            'time' => now()->format('H:i'),
        ]);
    }

    /**
     * Generate bot response based on user message — dynamic & random
     */
    private function generateBotResponse(string $message, int $userId): string
    {
        $msg = strtolower($message);
        $user = User::find($userId);

        // Greeting — random greeting style
        if (preg_match('/\b(halo|hai|hello|hi|hey|selamat|pagi|siang|sore|malam)\b/', $msg)) {
            $greetings = [
                "Halo " . $user->name . "! 👋 Saya exbarang Bot, asisten AI Anda. Ada yang bisa saya bantu hari ini? Ketik **'menu'** untuk melihat semua fitur!",
                "Hai " . $user->name . "! 😊 Senang bertemu Anda! Saya bisa bantu cari produk, cek pesanan, atau ngobrol santai. Apa yang Anda butuhkan?",
                "Hey " . $user->name . "! 🚀 Ready untuk jual-beli hari ini? Saya di sini untuk membantu apapun yang Anda butuhkan!",
            ];
            return $greetings[array_rand($greetings)];
        }

        // Recommend products — dynamic from database
        if (preg_match('/\b(rekomendasi|rekomend|suggest|produk apa|bagus|carikan|cari produk|trending|populer)\b/', $msg)) {
            $products = Product::where('status', 'active')->inRandomOrder()->limit(3)->with('images')->get();
            if ($products->count() > 0) {
                $response = "🎯 **Rekomendasi Produk Pilihan untuk Anda:**\n\n";
                foreach ($products as $p) {
                    $img = $p->images->first() ? "📷 Ada foto" : "";
                    $response .= "• **" . $p->title . "**\n";
                    $response .= "  💰 Rp " . number_format($p->price, 0, ',', '.') . " | Grade " . $p->grade . " | " . $img . "\n";
                    $response .= "  👉 Lihat detail: /products/" . $p->id . "\n\n";
                }
                $response .= "💡 Mau rekomendasi lain? Ketik **'rekomendasi'** lagi untuk produk berbeda!";
                return $response;
            }
            return "Maaf, belum ada produk aktif saat ini. Coba lagi nanti ya! 🛍️";
        }

        // Random product browse
        if (preg_match('/\b(acak|random|surprise|kejutan|produk acak)\b/', $msg)) {
            $product = Product::where('status', 'active')->inRandomOrder()->with('images')->first();
            if ($product) {
                return "🎲 **Surprise Product!**\n\n📦 **" . $product->title . "**\n💰 Rp " . number_format($product->price, 0, ',', '.') . "\n📊 Grade " . $product->grade . " — " . $product->gradeLabel() . "\n📍 " . ($product->location ?: 'Indonesia') . "\n\nKetik **'acak'** lagi untuk produk lain yang mungkin menarik untuk Anda!";
            }
            return "Belum ada produk untuk diacak. Coba lagi nanti! 🎲";
        }

        // Fun facts / sustainability
        if (preg_match('/\b(fakta|fun fact|menarik|tahukah|did you know|lingkungan|recycle|daur ulang|sustainable)\b/', $msg)) {
            $facts = [
                "🌱 **Tahukah Anda?**\n\nMembeli barang bekas mengurangi emisi karbon hingga 70% dibanding membeli baru! Setiap transaksi di exbarang = ikut menyelamatkan bumi. 🌍",
                "♻️ **Fun Fact:**\n\nProduksi 1 smartphone baru menghasilkan ~70kg CO2! Dengan beli bekas, Anda mengurangi jejak karbon secara signifikan. Hebat kan? 📱🌍",
                "💡 **Tahukah Anda?**\n\nIndustri fashion adalah salah satu penyumbang polusi terbesar di dunia. Beli pakaian bekas = mengurangi 60% limbah tekstil! 👕♻️",
                "🌍 **Fun Fact:**\n\nJika setiap orang membeli 1 barang bekas per tahun, setara dengan menanam 100 juta pohon! Bayangkan dampaknya. 🌳",
                "🔧 **Tahukah Anda?**\n\nBarang elektronik bekas seringkali memiliki kualitas yang sama dengan yang baru, hanya saja kemasannya sudah dibuka! Hemat hingga 50%. 💰",
                "📊 **Fun Fact:**\n\nMarketplace barang bekas di Indonesia tumbuh 35% per tahun! Anda bagian dari tren sustainable yang luar biasa. 🚀",
            ];
            return $facts[array_rand($facts)];
        }

        // Jokes / fun
        if (preg_match('/\b(joke|lelucon|lucu|humor|bodo|gabut|bosen|hibur|lawak)\b/', $msg)) {
            $jokes = [
                "😄 Kenapa pembeli di exbarang tidak pernah nyesel? Karena uangnya di-escrow, bukan di-ekskalasi! 😂",
                "🛒 Customer: \"Bang, ini iPhone bekas masih bisa nelpon?\"\nSeller: \"Bisa dong! Yang telpon biasanya kartu kreditnya.\" 💳😂",
                "📦 Kenapa kurir exbarang paling dipercaya? Karena mereka selalu 'J&T' (Jujur & Tepat)! 😆",
                "🤖 Bot: \"Saya dibilang robot yang kaku.\"\nUser: \"Emang iya.\"\nBot: \"... Ya iyalah, saya emang kode PHP!\" 💻😂",
                "💰 Cara menghasilkan uang dari barang bekas: 1. Buka exbarang 2. Jual barang 3. Profit 4. Beli barang bekas lagi 5. Jual lagi 6. Infinite money glitch! 🤑",
            ];
            return $jokes[array_rand($jokes)];
        }

        // Shopping tips — random
        if (preg_match('/\b(tips|saran|advice|trik|cara hemat|hemat|pintar)\b/', $msg)) {
            $tips = [
                "💡 **Tips Belanja Pintar:**\n\n1. Selalu cek **grade** sebelum beli — Grade A = hampir baru!\n2. Manfaatkan **Flash Sale** untuk diskon hingga 50%\n3. Lihat **semua foto produk** untuk memastikan kondisi\n4. Cek **review penjual** dulu\n5. Gunakan poin loyalitas untuk voucher diskon!\n\nSelamat berhemat! 🎯",
                "🛍️ **Tips Jualan Cuan:**\n\n1. Foto produk dari **berbagai sudut** agar pembeli yakin\n2. Deskripsi jujur = review bintang 5 ⭐\n3. Respons cepat = pembeli happy = repeat order!\n4. Boost listing saat weekend (traffic tinggi)\n5. Upgrade ke Seller Pro untuk analytics + badge verified 👑\n\nSemoga laris! 🚀",
                "🔍 **Tips Cari Barang Bekas Berkualitas:**\n\n1. Cari **Grade A** untuk kondisi hampir baru\n2. Filter berdasarkan **lokasi** untuk hemat ongkir\n3. Cek **semua foto produk** — pastikan tidak ada defect tersembunyi\n4. Baca **review penjual** dari pembeli sebelumnya\n5. Gunakan **escrow** — jangan pernah bayar langsung!\n\nHappy hunting! 🛒",
                "💰 **Tips Hemat di exbarang:**\n\n• Setiap pembelian dapat **poin loyalitas** (1 poin per Rp 10K)\n• Tukar poin dengan **voucher diskon** atau **ongkir gratis**\n• Wishlist produk → dapat notifikasi saat harga turun!\n• Ikuti **Flash Sale** untuk deal terbaik\n• Review produk = +50 poin gratis!\n\nHemat-hemat tapi tetap cuan! ✨",
            ];
            return $tips[array_rand($tips)];
        }

        // Daily deals / cheapest products
        if (preg_match('/\b(deal|murah|termurah|diskon|promo|flash|hemat|budget)\b/', $msg)) {
            $products = Product::where('status', 'active')->orderBy('price', 'asc')->limit(3)->with('images')->get();
            if ($products->count() > 0) {
                $response = "💰 **Produk Termurah Hari Ini:**\n\n";
                foreach ($products as $p) {
                    $response .= "• " . $p->title . " — **Rp " . number_format($p->price, 0, ',', '.') . "**\n";
                    $response .= "  Grade " . $p->grade . " | " . $p->gradeLabel() . "\n\n";
                }
                $response .= "⚡ Jangan lupa cek **Flash Sale** untuk diskon ekstra!";
                return $response;
            }
            return "Belum ada produk tersedia saat ini. 🛒";
        }

        // How to buy
        if (preg_match('/\b(beli|beli barang|cara beli|membeli|checkout|pembelian)\b/', $msg)) {
            return "🛒 **Cara Membeli Barang:**\n\n1. Cari produk yang Anda inginkan di halaman Produk\n2. Klik produk untuk melihat detail, foto, dan grade\n3. Klik tombol **'Beli Sekarang'**\n4. Isi alamat pengiriman, pilih kurir & metode pembayaran\n5. Selesaikan pembayaran — dana akan ditahan di **Escrow**\n6. Tunggu penjual mengirim barang\n7. Setelah barang sampai, konfirmasi penerimaan di halaman Pesanan\n8. Dana baru dirilis ke penjual!\n\nDengan escrow, pembelian Anda 100% aman. 🔒";
        }

        // How to sell
        if (preg_match('/\b(jual|jual barang|cara jual|menjual|upload|pasang produk)\b/', $msg)) {
            return "🏪 **Cara Menjual Barang:**\n\n1. Login sebagai Seller\n2. Klik **'Jual Barang'** di menu dropdown\n3. Isi detail produk: judul, deskripsi, harga, grade\n4. Upload foto dari berbagai sudut (front, side, back, dll)\n5. Tunggu verifikasi admin (biasanya 1x24 jam)\n6. Setelah diverifikasi, produk aktif dan bisa dilihat pembeli\n\n💡 **Tips:** Upgrade ke Seller Pro untuk badge verified, boost listing, dan akses analytics premium!";
        }

        // Escrow
        if (preg_match('/\b(escrow|dana|pembayaran aman|jaminan|garansi)\b/', $msg)) {
            return "🔒 **Sistem Escrow exbarang:**\n\nEscrow adalah sistem penahanan dana untuk keamanan transaksi:\n\n• **Pembeli bayar** → Dana ditahan di escrow (bukan langsung ke penjual)\n• **Penjual kirim** → Barang dikirim ke pembeli\n• **Pembeli konfirmasi** → Setelah barang diterima & sesuai\n• **Dana dirilis** → Uang baru diteruskan ke penjual\n\n**Garansi Retur 3 Hari:** Jika barang tidak sesuai, Anda bisa retur dan uang kembali 100%!\n\nBiaya layanan escrow: 7% dari harga produk (ditanggung penjual).";
        }

        // Grading
        if (preg_match('/\b(grade|grading|kondisi|kualitas|grade a|grade b|grade c)\b/', $msg)) {
            return "📊 **Sistem Grading exbarang:**\n\n🟢 **Grade A** — Seperti Baru (95-99%)\n🟡 **Grade B** — Kondisi Baik (pemakaian normal wajar)\n🔴 **Grade C** — Cukup Layak (pemakaian signifikan, masih berfungsi)\n\nSetiap produk diverifikasi oleh tim profesional exbarang!";
        }

        // Order status / tracking — dynamic from database
        if (preg_match('/\b(pesanan|order|status)\b/', $msg)) {
            $orders = Order::where('buyer_id', $userId)->latest()->limit(3)->get();
            if ($orders->count() > 0) {
                $response = "📦 **Status Pesanan Terbaru Anda:**\n\n";
                foreach ($orders as $order) {
                    $response .= "• " . $order->order_number . " — **" . $order->statusLabel() . "**\n";
                    if ($order->tracking_number) {
                        $response .= "  Resi: " . $order->tracking_number . " (" . $order->shipping_courier . ")\n";
                    }
                    $response .= "\n";
                }
                $response .= "🔗 Kunjungi halaman **Track Pengiriman** di dashboard untuk timeline lengkap dan peta lokasi paket!";
                return $response;
            }
            return "📦 Anda belum memiliki pesanan. Mulai belanja dengan mencari produk di halaman utama! Ketik **'rekomendasi'** untuk ide produk.";
        }

        // Shipping / tracking
        if (preg_match('/\b(lacak|track|pengiriman|kirim|kurir|jne|j&t|sicepat|resi|estimasi|kapan sampai|maps|peta|lokasi paket)\b/', $msg)) {
            return "🚚 **Track Pengiriman dengan Peta:**\n\nAnda bisa melacak paket Anda dengan:\n\n1. Buka menu **Track Pengiriman** di dashboard\n2. Klik pesanan untuk detail lengkap\n3. Lihat **peta interaktif** yang menunjukkan posisi paket real-time!\n\n**Info yang tersedia:**\n• 🗺️ Peta lokasi paket (origin → current → destination)\n• Timeline lengkap (order → bayar → proses → kirim → sampai)\n• Nomor resi & kurir\n• Checkpoint kurir\n• Estimasi waktu sampai\n\nKurir: J&T Express, SiCepat, JNE Regular";
        }

        // Flash sale
        if (preg_match('/\b(flash sale)\b/', $msg)) {
            return "⚡ **Flash Sale exbarang:**\n\n• Diskon hingga **50%** dari harga normal\n• Stok terbatas — siapa cepat dia dapat!\n• Cek halaman **Flash Sale** untuk event aktif\n\n💡 **Tips:** Set notifikasi agar tidak ketinggalan flash sale berikutnya!";
        }

        // Auction
        if (preg_match('/\b(lelang|lelang barang|bid|auction|tawar|nawar)\b/', $msg)) {
            return "🔨 **Sistem Lelang exbarang:**\n\n• Barang koleksi & vintage langka dijual via lelang\n• Mulai dari harga awal (biasanya 40% dari nilai)\n• Bid tertinggi menang!\n\nCek halaman **Lelang** untuk melihat barang yang sedang dilelang sekarang!";
        }

        // Seller Pro
        if (preg_match('/\b(seller pro|pro|upgrade|boost|verified seller|subscribe)\b/', $msg)) {
            return "👑 **Seller Pro Membership:**\n\n✅ Badge **Verified Seller**\n✅ **Boost Listing** — produk tampil di urutan teratas\n✅ **Analytics Premium** — laporan keuangan & penjualan detail\n✅ Prioritas verifikasi produk\n\nHanya **Rp 50.000/bulan**!\n\nKlik **Subscribe** di dashboard Anda untuk upgrade!";
        }

        // Loyalty points
        if (preg_match('/\b(poin|loyalty|reward|hadiah)\b/', $msg)) {
            $points = $user->loyalty_points;
            $tips = [
                "🪙 Poin Anda: **" . number_format($points) . " poin**\n\nCara dapat poin: belanja (1 pt/Rp 10K), review (+50 pt), login harian (+10 pt)\n\nTukar poin dengan voucher diskon atau ongkir gratis!",
                "💰 **" . number_format($points) . " poin** di akun Anda!\n\n💡 Cukup " . number_format(max(0, 500 - $points)) . " poin lagi untuk voucher Rp 25.000!\n\nBelanja sekarang untuk kumpulin poin lebih cepat! 🚀",
            ];
            return $tips[array_rand($tips)];
        }

        // Wishlist
        if (preg_match('/\b(wishlist|favorit|simpan|save)\b/', $msg)) {
            $count = $user->wishlists()->count();
            return "❤️ Anda memiliki **" . $count . " produk** di wishlist.\n\nKlik ikon hati ❤️ di produk mana pun untuk menyimpannya. Anda akan mendapat notifikasi jika harga turun!";
        }

        // Register / account
        if (preg_match('/\b(daftar|registrasi|akun|register|buat akun)\b/', $msg)) {
            return "📝 **Cara Daftar:**\n\n1. Klik **Daftar** di pojok kanan atas\n2. Isi nama, email, dan password\n3. Pilih peran: **Pembeli** atau **Penjual**\n4. Akun langsung aktif!\n\nGratis dan tanpa biaya! 🚀";
        }

        // Retur / refund
        if (preg_match('/\b(retur|refund|kembali|uang kembali|komplain|tidak sesuai)\b/', $msg)) {
            return "↩️ **Kebijakan Retur 3 Hari:**\n\n• Jika barang **tidak sesuai deskripsi**, retur dalam **3 hari**\n• Uang **kembali 100%** jika terbukti tidak sesuai\n• Dana tetap aman di escrow sampai Anda puas!\n\nBuka pesanan → klik **Komplain/Ajukan Retur**";
        }

        // Payment methods
        if (preg_match('/\b(bayar|pembayaran|gopay|ovo|qris|transfer|bca|dana|payment)\b/', $msg)) {
            return "💳 **Metode Pembayaran:**\n\n📱 E-Wallet: GoPay, OVO, DANA\n🏦 Transfer: BCA, Mandiri, BNI\n📱 QRIS — Scan & Bayar instan\n\nSemua via **Escrow** — aman dan terpercaya! 🔒";
        }

        // Weather / mood based
        if (preg_match('/\b(cuaca|hujan|panas|dingin|mood|sedih|senang|capek|stress)\b/', $msg)) {
            $moodResponses = [
                "🌧️ Hujan di luar? Sempurna untuk belanja online! \n\nCek koleksi jaket dan sweater bekas grade A — hangat dan hemat! 🧥\n\nKetik **'rekomendasi'** untuk ide produk.",
                "☀️ Cuaca cerah = waktu yang tepat untuk jual barang tak terpakai! \n\nFoto produk dengan pencahayaan alami = lebih menarik pembeli. 📸\n\nKetik **'tips'** untuk tips jualan.",
                "😊 Senang hari ini? Rayakan dengan belanja barang bekas berkualitas! \n\nAtau jual barang yang tidak terpakai untuk tambah cuan! 💰",
                "😢 Sedih? Jangan khawatir! Belanja barang bekas bisa boost mood — dapat barang bagus dengan harga miring! 🛍️\n\nKetik **'rekomendasi'** untuk produk seru!",
                "😴 Capek? Istirahat dulu, lalu cari barang impian di exbarang. Siapa tahu nemu deal mantap! 😎",
            ];
            return $moodResponses[array_rand($moodResponses)];
        }

        // Quiz / Trivia
        if (preg_match('/\b(quiz|kuis|trivia|tebak|pertanyaan|tanya|tantangan|challenge)\b/', $msg)) {
            $quizzes = [
                "🧠 **Quiz Time!**\n\nBerapa lama rata-rata smartphone bertahan sebelum diganti?\n\nA. 1 tahun\nB. 2-3 tahun ✅\nC. 5 tahun\nD. 10 tahun\n\n📱 Jawaban: **B**! Karena itu, beli bekas yang masih 1-2 tahun = nilai terbaik! Ketik **'quiz'** untuk pertanyaan lain!",
                "🎯 **Trivia exbarang!**\n\nTahukah Anda? Industri fast fashion menghasilkan 10% emisi karbon global! Lebih banyak dari penerbangan + pelayaran digabungkan.\n\n🌱 Beli pakaian bekas = langkah kecil, dampak besar!\n\nKetik **'quiz'** lagi untuk trivia lain!",
                "🧩 **Tebak-tebakan!**\n\nApa yang selalu naik tapi tidak pernah turun?\n\n🤔 Jawaban: **Umur**! Tapi harga barang bekas di exbarang bisa turun — manfaatkan Flash Sale! ⚡\n\nKetik **'quiz'** untuk tebakan lain!",
                "💡 **Quiz Ekonomi!**\n\nBerapa % uang yang bisa dihemat dengan beli barang bekas berkualitas?\n\nA. 10-20%\nB. 30-50% ✅\nC. 1-5%\nD. 0%\n\n🎉 Rata-rata hemat **30-50%** dari harga baru! Smart shopping!",
                "🔬 **Trivia Sains!**\n\nBerapa liter air yang dibutuhkan untuk membuat 1 celana jeans baru?\n\nA. 100 liter\nB. 1.000 liter\nC. 7.000 liter ✅\nD. 100.000 liter\n\n💧 **7.000 liter**! Beli jeans bekas = hemat ribuan liter air! 🌍",
                "🏆 **Quiz Teknologi!**\n\nBerapa gram emas yang terkandung di 1 ton smartphone bekas?\n\nA. 1 gram\nB. 30 gram\nC. 300 gram ✅\nD. 3.000 gram\n\n⚡ **300 gram!** 80x lebih banyak dari 1 ton bijih emas! Makanya, recycle elektronik itu penting! ♻️",
            ];
            return $quizzes[array_rand($quizzes)];
        }

        // Motivasi / Inspirasi
        if (preg_match('/\b(motivasi|semangat|inspirasi|quote|kata|bijak|galau|down|putus asa|mager)\b/', $msg)) {
            $motivations = [
                "💪 **Semangat " . $user->name . "!**\n\n\"Sukses bukan soal besar kecilnya langkah, tapi konsistensi dalam melangkah.\"\n\nMulai dari jual 1 barang tak terpakai hari ini. Langkah kecil, hasil besar! 🚀",
                "🌟 **Quote Hari Ini:**\n\n\"The best time to start was yesterday. The second best time is NOW.\"\n\nJangan tunda lagi — mulai bersihkan lemari, jual yang nggak terpakai, dan hasilkan uang! 💰",
                "🔥 **Motivasi Pagi:**\n\n\"Orang sukses bukan yang punya segalanya, tapi yang tahu cara memaksimalkan apa yang dimiliki.\"\n\nExbarang bantu Anda memaksimalkan nilai barang yang sudah ada! ♻️✨",
                "⭐ **Inspirasi:**\n\n\"Sustainabilitas bukan tren — itu masa depan. Dan Anda sudah jadi bagiannya.\"\n\nSetiap transaksi di exbarang = langkah menuju dunia yang lebih baik. 🌍💚",
                "🦋 **Kata Bijak:**\n\n\"Barang bekas ≠ murahan. Barang bekas = pintar belanja.\"\n\nSmarter not harder! Grade A di exbarang = kualitas premium, harga hemat. 🎯",
            ];
            return $motivations[array_rand($motivations)];
        }

        // Zodiak / Ramalan
        if (preg_match('/\b(zodiak|zodiac|horoskop|horoscope|ramalan|bintang|aries|taurus|gemini|cancer|leo|virgo|libra|scorpio|sagitarius|capricorn|aquarius|pisces)\b/', $msg)) {
            $zodiacPredictions = [
                "♈ **Ramalan Belanja Hari Ini:**\n\n🛒 **Aries:** Hari yang bagus untuk berburu elektronik bekas!\n🐂 **Taurus:** Cek koleksi tas kulit — ada yang cocok buat kamu!\n👯 **Gemini:** Flash sale hari ini bikin kamu beruntung!\n🦀 **Cancer:** Investasi di barang vintage — nilainya naik!\n\nKetik zodiak kamu untuk ramalan personal! 🌟",
                "🔮 **Ramalan Shopping " . $user->name . ":**\n\nHari ini bintang menunjukkan keberuntungan di:\n\n⭐ Elektronik → Diskon tersembunyi menanti\n⭐ Fashion → Deal fashion yang sayang dilewatkan\n⭐ Koleksi → Barang langka mungkin muncul hari ini\n\nCek halaman produk sekarang! 🛍️",
                "✨ **Ramalan exbarang Hari Ini:**\n\nAngka keberuntungan: **" . rand(1, 99) . "**\nWarna beruntung: **" . ['Hijau', 'Emas', 'Biru', 'Merah'][rand(0, 3)] . "**\nKategori beruntung: **" . ['Elektronik', 'Fashion', 'Koleksi', 'Furniture'][rand(0, 3)] . "**\n\n🎯 Coba cari produk dengan keywords di atas — siapa tahu beruntung! 🍀",
            ];
            return $zodiacPredictions[array_rand($zodiacPredictions)];
        }

        // Cerita / Story
        if (preg_match('/\b(cerita|story|dongeng|kisah|narasi|bercerita)\b/', $msg)) {
            $stories = [
                "📖 **Kisah Sukses Seller exbarang:**\n\nBudi, mahasiswa di Jogja, mulai jual buku bekas di exbarang. Dalam 3 bulan:\n\n📚 200+ buku terjual\n💰 Pendapatan Rp 5 juta/bulan\n⭐ Rating 4.9/5\n\nSekarang Budi sudah jadi Seller Pro dan expand ke elektronik bekas! 🚀\n\n*\"exbarang mengubah cara saya melihat barang tak terpakai\"* — Budi\n\nKetik **'cerita'** untuk kisah lain!",
                "📖 **Fun Story:**\n\nSeorang kolektor di Jakarta menemukan jam tangan vintage tahun 1960 di exbarang seharga Rp 500.000. Ternyata, setelah di-appraise, nilainya **Rp 15 juta**! 🤯\n\nMoral: Treasure hunting di exbarang bisa jadi hobi yang menguntungkan! 💎\n\nKetik **'cerita'** untuk story lain!",
                "📖 **Tahukah Anda?**\n\nSetiap detik, setara 1 truk sampah tekstil dibuang ke tempat pembuangan. Tapi marketplace seperti exbarang membantu mengurangi ini!\n\nDi exbarang:\n🌱 Sudah menyelamatkan **ribuan barang** dari tempat sampah\n♻️ Mengurangi **tonase emisi karbon**\n💚 Membantu **ribuan keluarga** berhemat\n\nAnda bagian dari solusi! 🌍",
            ];
            return $stories[array_rand($stories)];
        }

        // Game / Permainan
        if (preg_match('/\b(game|main|permainan|tebak angka|angka|lucky|untung|gacha|spin)\b/', $msg)) {
            $luckyNumber = rand(1, 100);
            $prize = '';
            if ($luckyNumber <= 10) {
                $prize = "🎉 **JACKPOT!** Anda dapat angka spesial! Cek Flash Sale — mungkin ada deal yang menanti! ⚡";
            } elseif ($luckyNumber <= 30) {
                $prize = "🍀 **Beruntung!** Hari ini hari yang bagus untuk belanja. Ketik **'rekomendasi'** untuk produk pilihan!";
            } elseif ($luckyNumber <= 60) {
                $prize = "✨ **Lumayan!** Coba lihat-lihat produk dulu — mungkin ada yang menarik hati! 🛍️";
            } else {
                $prize = "🔄 **Coba lagi!** Fortune favors the bold — ketik **'game'** untuk putar lagi! 🎲";
            }
            return "🎰 **Lucky Spin exbarang!**\n\nAnda memutar roda keberuntungan...\n🎲 Angka Anda: **" . $luckyNumber . "**\n\n" . $prize;
        }

        // Kalkulasi / Hitung
        if (preg_match('/\b(hitung|kalkulator|kalkulasi|berapa|convert|konversi)\b/', $msg)) {
            return "🧮 **Kalkulator Hemat exbarang:**\n\nContoh penghematan beli barang bekas:\n\n📱 iPhone bekas Grade A: **Rp 8 juta** vs baru Rp 15 juta → Hemat **Rp 7 juta** (47%)\n💻 MacBook bekas: **Rp 12 juta** vs baru Rp 22 juta → Hemat **Rp 10 juta** (45%)\n👟 Sneakers bekas Grade B: **Rp 400K** vs baru Rp 2 juta → Hemat **Rp 1.6 juta** (80%)\n\n💡 Total potensi hemat per tahun: **Rp 5-15 juta**!\n\nKetik **'deal'** untuk lihat produk termurah sekarang!";
        }

        // Musik / Hiburan
        if (preg_match('/\b(musik|lagu|song|nyanyi|spotify|playlist|dengar)\b/', $msg)) {
            $playlists = [
                "🎵 **Playlist Belanja exbarang:**\n\n1. \"Happy\" — Pharrell Williams 😊\n2. \"Can't Stop the Feeling\" — Justin Timberlake 💃\n3. \"Uptown Funk\" — Bruno Mars 🕺\n4. \"Shake It Off\" — Taylor Swift 🎶\n5. \"Good as Hell\" — Lizzo 🔥\n\nBelanja sambil dengerin playlist ini = double happiness! 🎧",
                "🎶 **Mood Music untuk Scrolling Produk:**\n\nGenre: Lo-fi beats + chill vibes 🌿\n\n• Cocok untuk browsing santai di exbarang\n• Bikin rileks saat pilih-pilih produk\n• Sempurna untuk sesi midnight shopping! 🌙\n\nKetik **'rekomendasi'** sambil dengerin musik favorit!",
            ];
            return $playlists[array_rand($playlists)];
        }

        // Makanan / Food
        if (preg_match('/\b(makan|lapar|makanan|food|masak|resep|kuliner|minum|kopi|teh)\b/', $msg)) {
            $foodResponses = [
                "🍜 **Lapar?** Sambil nunggu makanan, yuk scrolling produk di exbarang! \n\nIdea: beli peralatan dapur bekas Grade A — wajan cast iron vintage, blender, dll. Hemat dan berkualitas! 🍳\n\nKetik **'rekomendasi'** untuk lihat peralatan dapur!",
                "☕ **Ngopi dulu!** Sambil ngopi santai, cek beberapa deal menarik hari ini.\n\n• Budget < Rp 100K? Ketik **'deal'**\n• Mau surprise? Ketik **'acak'** \n• Mau ngobrol? Ketik apa aja! 😊",
                "🍕 **Fun Fact Makanan x exbarang:**\n\nUang yang Anda hemat dari beli barang bekas bisa dipakai untuk:\n🍔 150+ burger\n🍕 80+ pizza\n☕ 200+ kopi\n\nBelanja smart = makan enak! 😋",
            ];
            return $foodResponses[array_rand($foodResponses)];
        }

        // Waktu / Jam
        if (preg_match('/\b(jam berapa|waktu|tanggal|hari ini|hari apa|sekarang)\b/', $msg)) {
            $now = now();
            $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $day = $dayNames[$now->dayOfWeek];
            return "🕐 **Sekarang:**\n\n📅 " . $day . ", " . $now->format('d M Y') . "\n⏰ " . $now->format('H:i') . " WIB\n\n" . ($now->hour >= 22 || $now->hour < 6 ? "🌙 Sudah malam! Tapi exbarang tetap buka 24/7. Happy midnight shopping! 🛒" : ($now->hour < 12 ? "☀️ Selamat pagi! Waktu yang tepat untuk cek produk baru hari ini!" : ($now->hour < 18 ? "🌤️ Selamat siang! Ada promo menarik menanti — ketik **'deal'**!" : "🌆 Selamat sore! Relax browsing sambil santai! 🍃")));
        }

        // Tentang exbarang
        if (preg_match('/\b(tentang|about|siapa|apa itu exbarang|info|informasi)\b/', $msg)) {
            return "🏪 **Tentang exbarang.id:**\n\nexbarang adalah marketplace barang bekas #1 di Indonesia!\n\n✅ **Grading Transparan** — Grade A/B/C oleh tim profesional\n✅ **Escrow Payment** — Dana aman hingga barang diterima\n✅ **Garansi Retur 3 Hari** — Tidak sesuai? Uang kembali 100%\n✅ **Foto Multi-sudut** — Lihat detail produk dari berbagai sisi\n✅ **Flash Sale** — Diskon hingga 50%\n✅ **Lelang Premium** — Barang langka & vintage\n✅ **Seller Pro** — Verified seller + analytics\n\n🌱 Misi kami: Mendukung gaya hidup sustainable sambil berhemat!\n\nAda pertanyaan lain? Ketik apa saja! 😊";
        }

        // Help / menu
        if (preg_match('/\b(bantuan|help|bantu|menu|apa yang bisa|fitur)\b/', $msg)) {
            return "🤖 **exbarang Bot — Menu Lengkap:**\n\n🛒 **Belanja:** Cara Beli · Cara Jual · Escrow · Grading\n📦 **Pesanan:** Status · Track · Resi · Estimasi\n🎯 **Produk:** Rekomendasi · Acak · Deal · Flash Sale · Lelang\n💡 **Info:** Tips · Fakta · Cerita · Tentang\n🎮 **Fun:** Quiz · Joke · Game · Motivasi · Zodiak · Musik\n👤 **Akun:** Poin · Wishlist · Seller Pro · Daftar\n💬 **Lainnya:** Hitung · Waktu · Cuaca · Makanan\n\n✨ Atau langsung **ngobrol bebas** — saya bisa bahas apa saja!\n\nKetik keyword untuk info detail!";
        }

        // Thanks
        if (preg_match('/\b(terima kasih|makasih|thanks|thank you|thx)\b/', $msg)) {
            $thanks = [
                "Sama-sama, " . $user->name . "! 😊 Senang bisa membantu!",
                "Anytime! 🚀 Jangan ragu tanya lagi ya!",
                "Dengan senang hati! 💚 Semoga harimu menyenangkan!",
                "Kapan saja! 🤖 exbarang Bot selalu siap membantu!",
            ];
            return $thanks[array_rand($thanks)];
        }

        // Dynamic fallback — much more varied and engaging
        $fallbacks = [
            "Hmm, saya belum sepenuhnya mengerti. 🤔 Tapi coba ketik **'menu'** untuk melihat semua yang bisa saya lakukan, atau **'rekomendasi'** untuk lihat produk pilihan!",
            "Menarik! 🤔 Saya bisa bantu lebih banyak — coba **'tips'** untuk tips belanja, **'fakta'** untuk fun fact, atau **'acak'** untuk produk surprise! 🎲",
            "Saya belum punya jawaban spesifik untuk itu, tapi saya bisa: cari produk 🎯, kasih tips 💡, cerita fun fact 🌱, atau kasih joke 😄. Ketik **'menu'** untuk semua opsi!",
            "Eh, itu topik baru! 🤖 Sementara itu, coba **'rekomendasi'** untuk produk pilihan, atau **'deal'** untuk produk termurah hari ini! 💰",
            "Hmm, ketik **'menu'** ya untuk lihat semua fitur saya! Atau coba **'acak'** untuk product surprise! 🎲✨",
            "Wah, saya suka semangatnya! 🔥 Coba salah satu ini:\n• **'quiz'** — Uji pengetahuan!\n• **'motivasi'** — Kata-kata bijak\n• **'game'** — Lucky spin!\n• **'zodiak'** — Ramalan hari ini\n\nAtau tanya apa saja! 😊",
            "Oke " . $user->name . "! 😄 Saya memang masih belajar, tapi saya bisa banyak hal lho! Coba ketik **'cerita'** untuk kisah seru, atau **'joke'** untuk ketawa bareng! 😆",
            "Noted! 📝 By the way, tahukah Anda ada **" . Product::where('status', 'active')->count() . " produk** aktif di exbarang sekarang? Ketik **'acak'** untuk lihat satu secara random! 🎲",
            "Hmm, saya belum paham konteksnya. Tapi hey, saya jago di:\n🧠 Quiz & Trivia\n😂 Jokes\n🎰 Lucky Spin\n🔮 Ramalan\n📖 Cerita\n\nPilih salah satu? 😊",
            "Menarik banget topiknya! 😄 Sementara saya belajar tentang itu, yuk coba fitur seru:\n\n🎯 Ketik **'quiz'** — Uji pengetahuan\n🎲 Ketik **'game'** — Lucky spin\n💡 Ketik **'tips'** — Tips jitu\n\nAtau curhat aja, saya siap dengerin! 🫂",
        ];
        return $fallbacks[array_rand($fallbacks)];
    }
}

